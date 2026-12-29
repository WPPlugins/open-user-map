<?php
namespace OpenUserMapPlugin\Base;

/** Keep stored location data out of WordPress's later shortcode pass. */
class LocationOutput {
    public static function html($html) {
        // Hex entities survive do_shortcode()'s decimal-bracket placeholder cleanup.
        return str_replace(array('[', ']', '&#91;', '&#93;'), array('&#x5B;', '&#x5D;', '&#x5B;', '&#x5D;'), $html);
    }

    /** Repair only the surplus quote entities left in known attributes by the old save bug. */
    public static function repair_description_attributes($html) {
        if (!is_string($html) || $html === '' || !function_exists('wp_kses_attr_parse')) {
            return $html;
        }
        $entity = '(?:&quot;|&apos;|&#0*(?:34|39);|&#x0*(?:22|27);)';
        if (!preg_match('~' . $entity . '~i', $html)) {
            return $html;
        }
        // Never decode the entire description; only trim quote entities from the
        // edges of actual attribute values. Core's parser separates attributes
        // from quoted text (including on WordPress versions before the HTML API).
        $wrapper = '(?:' . preg_quote('\\', '~') . ')*' . $entity;
        $repaired = false;
        $result = preg_replace_callback('~<!--[\s\S]*?-->(*SKIP)(*F)|<[a-zA-Z][a-zA-Z0-9:-]*(?:[^<>"\']++|"[^"]*"|\'[^\']*\')*+>~', function ($match) use ($wrapper, &$repaired) {
            $attributes = wp_kses_attr_parse($match[0]);
            if ($attributes === false) {
                return $match[0];
            }
            $changed = false;
            $has_control_damage = false;
            foreach ($attributes as $attribute) {
                if (preg_match('~^\s*(?:class|rel|target)\s*=\s*(["\'])(.*?)\1\s*$~isD', $attribute, $control)
                    && preg_match('~^(?:' . $wrapper . ')+|(?:' . $wrapper . ')+$~iD', $control[2])) {
                    $has_control_damage = true;
                }
            }
            foreach ($attributes as &$attribute) {
                if (!preg_match('~^(\s*)(href|src|class|rel|target)(\s*=\s*)(["\'])(.*?)\4(\s*)$~isD', $attribute, $parts)) {
                    continue;
                }
                $value = $parts[5];
                $candidate = preg_replace('~^(?:' . $wrapper . ')+|(?:' . $wrapper . ')+$~iD', '', $value);
                if (!is_string($candidate) || $candidate === '' || $candidate === $value) {
                    continue;
                }
                $name = strtolower($parts[2]);
                $decoded = html_entity_decode($candidate, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if ($name === 'href' || $name === 'src') {
                    // A repair must not expose scripts or other disallowed protocols.
                    // Only recover clearly valid URL/path values; encoded quotes in
                    // the middle of query strings and all other attributes stay intact.
                    // A trailing quote alone could belong to a real URL, especially
                    // a query value. Require independent damage on the same tag.
                    if (!preg_match('~^(?:' . $wrapper . ')+~i', $value)
                        && (!$has_control_damage || strpbrk($candidate, '?#') !== false)) {
                        continue;
                    }
                    if (wp_kses_bad_protocol($decoded, wp_allowed_protocols()) !== $decoded) {
                        // Drop the unsafe URL rather than expose it by removing quotes.
                        $attribute = '';
                        $changed = true;
                        continue;
                    }
                    if (preg_match('~[\x00-\x20<>"\'\\\\]~', $decoded)) {
                        continue;
                    }
                } elseif ($name === 'target') {
                    if (!preg_match('~^_(?:blank|self|parent|top)$~iD', $decoded)) {
                        continue;
                    }
                } elseif (!preg_match('~^[a-zA-Z0-9_:\-]+(?:[ \t]+[a-zA-Z0-9_:\-]+)*$~D', $decoded)) {
                    continue;
                }
                $attribute = $parts[1] . $parts[2] . $parts[3] . $parts[4] . esc_attr($decoded) . $parts[4] . $parts[6];
                $changed = true;
            }
            unset($attribute);
            if (!$changed) {
                return $match[0];
            }
            $repaired = true;
            return implode('', $attributes);
        }, $html);
        // Re-run WordPress's HTML allowlist after changing any attribute value.
        // Otherwise preserve valid existing content byte-for-byte.
        return $repaired && is_string($result) ? wp_kses_post($result) : $html;
    }

    public static function json($data) {
        $json = wp_json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            return 'null';
        }

        // Escape brackets in JSON strings only; array delimiters must remain intact.
        // JavaScript restores the exact text, while the_content cannot execute it.
        $escaped = preg_replace_callback('/"(?:[^"\\\\]++|\\\\.)*+"/s', function ($match) {
            return str_replace(array('[', ']'), array('\\u005b', '\\u005d'), $match[0]);
        }, $json);
        return is_string($escaped) ? $escaped : 'null';
    }
}
