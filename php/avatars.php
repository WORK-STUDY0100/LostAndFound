<?php
function getPresetAvatars() {
    // 20 diverse characters (background color, skin tone, hair color, hairstyle, glasses, and shirt color)
    $characters = [
        ["#dbeafe", "#f1c27d", "#1e293b", "short",   true,  "#2563eb"], // 1. Young man with glasses and a blue shirt
        ["#fce7f3", "#ffdbac", "#7c2d12", "long",    false, "#db2777"], // 2. Girl with long brown hair
        ["#fef3c7", "#c68642", "#0f172a", "curly",   false, "#d97706"], // 3. Young man with curly hair
        ["#dcfce7", "#ffdbac", "#d97706", "ponytail",true,  "#16a34a"], // 4. Girl with a ponytail and glasses
        ["#e0e7ff", "#8d5524", "#09090b", "buzz",    false, "#4f46e5"], // 5. Young man with a sporty look
        ["#fae8ff", "#f1c27d", "#581c87", "bob",     false, "#9333ea"], // 6. Girl with a modern bob haircut
        ["#ffedd5", "#e0ac69", "#27272a", "spiky",   true,  "#ea580c"], // 7. Young man with spiky hair and glasses
        ["#ccfbf1", "#ffdbac", "#1e293b", "hijab",   false, "#0d9488"], // 8. Stylish girl wearing a hijab
        ["#f1f5f9", "#f1c27d", "#334155", "side",    false, "#0f172a"], // 9. Classic-looking young man
        ["#ffe4e6", "#c68642", "#1c1917", "long",    true,  "#e11d48"], // 10. Girl with glasses and dark hair
        ["#ecfccb", "#ffdbac", "#92400e", "cap",     false, "#65a30d"], // 11. Young man wearing a sports cap
        ["#f3e8ff", "#f1c27d", "#701a75", "hijab",   true,  "#7e22ce"], // 12. Girl wearing a hijab and glasses
        ["#e0f2fe", "#8d5524", "#18181b", "short",   true,  "#0284c7"], // 13. Young man with prescription glasses
        ["#fef9c3", "#ffdbac", "#b45309", "bob",     false, "#ca8a04"], // 14. Girl with blonde hair
        ["#fee2e2", "#e0ac69", "#1e293b", "curly",   true,  "#dc2626"], // 15. Young man with curly hair and glasses
        ["#d1fae5", "#f1c27d", "#064e3b", "ponytail",false, "#059669"], // 16. Girl with a college-inspired look
        ["#ede9fe", "#c68642", "#0f172a", "cap",     true,  "#6d28d9"], // 17. Young man wearing a cap and glasses
        ["#fce7f3", "#ffdbac", "#831843", "long",    false, "#be185d"], // 18. Girl with a pink look
        ["#f3f4f6", "#e0ac69", "#111827", "side",    true,  "#374151"], // 19. Formal-looking young man with glasses
        ["#dbeafe", "#f1c27d", "#1e3a8a", "hijab",   false, "#1d4ed8"], // 20. Girl wearing a sky-blue hijab
    ];

    $avatars = [];
    foreach ($characters as $i => $ch) {
        [$bg, $skin, $hair, $style, $glasses, $shirt] = $ch;
        $num = $i + 1;

        $backHair = "";
        $frontHair = "";

        if ($style === "long") {
            $backHair  = '<rect x="26" y="26" width="48" height="52" rx="22" fill="' . $hair . '"/>';
            $frontHair = '<path d="M28 42 C28 20, 72 20, 72 42 C64 30, 36 30, 28 42 Z" fill="' . $hair . '"/>';
        } elseif ($style === "bob") {
            $backHair  = '<rect x="27" y="25" width="46" height="40" rx="20" fill="' . $hair . '"/>';
            $frontHair = '<path d="M28 40 C28 21, 72 21, 72 40 C62 32, 38 32, 28 40 Z" fill="' . $hair . '"/>';
        } elseif ($style === "ponytail") {
            $backHair  = '<circle cx="70" cy="34" r="11" fill="' . $hair . '"/>';
            $frontHair = '<path d="M29 40 C29 21, 71 21, 71 40 C60 30, 40 30, 29 40 Z" fill="' . $hair . '"/>';
        } elseif ($style === "hijab") {
            $backHair  = '<path d="M24 44 C24 18, 76 18, 76 44 L78 86 L22 86 Z" fill="' . $shirt . '"/>';
            $frontHair = '<path d="M30 42 C30 24, 70 24, 70 42 C66 62, 34 62, 30 42 Z" fill="none" stroke="#ffffff55" stroke-width="2"/>';
        } elseif ($style === "curly") {
            $frontHair = '<circle cx="34" cy="28" r="8" fill="' . $hair . '"/><circle cx="45" cy="24" r="9" fill="' . $hair . '"/><circle cx="57" cy="24" r="9" fill="' . $hair . '"/><circle cx="66" cy="29" r="8" fill="' . $hair . '"/>';
        } elseif ($style === "spiky") {
            $frontHair = '<polygon points="29,38 34,20 43,30 50,17 57,30 66,20 71,38" fill="' . $hair . '"/>';
        } elseif ($style === "cap") {
            $frontHair = '<path d="M29 36 C29 20, 71 20, 71 36 Z" fill="' . $shirt . '"/><rect x="27" y="33" width="52" height="5" rx="2.5" fill="#1e293b"/>';
        } elseif ($style === "buzz") {
            $frontHair = '<path d="M30 38 C30 23, 70 23, 70 38 C62 31, 38 31, 30 38 Z" fill="' . $hair . '"/>';
        } else {
            // short / side
            $frontHair = '<path d="M29 40 C28 20, 72 20, 71 40 C65 29, 42 28, 29 40 Z" fill="' . $hair . '"/>';
        }

        $glassesSvg = $glasses
            ? '<rect x="35" y="42" width="12" height="8" rx="2" fill="none" stroke="#1e293b" stroke-width="2.2"/>'
              . '<rect x="53" y="42" width="12" height="8" rx="2" fill="none" stroke="#1e293b" stroke-width="2.2"/>'
              . '<line x1="47" y1="45" x2="53" y2="45" stroke="#1e293b" stroke-width="2.2"/>'
            : '';

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">'
             . '<rect width="100" height="100" rx="50" fill="' . $bg . '"/>'
             . $backHair
             . '<path d="M22 92 C22 70, 78 70, 78 92 Z" fill="' . $shirt . '"/>'
             . '<rect x="43" y="58" width="14" height="14" rx="5" fill="' . $skin . '"/>'
             . '<ellipse cx="50" cy="45" rx="19" ry="22" fill="' . $skin . '"/>'
             . $frontHair
             . '<circle cx="41" cy="46" r="2.3" fill="#1e293b"/>'
             . '<circle cx="59" cy="46" r="2.3" fill="#1e293b"/>'
             . '<path d="M44 55 Q50 60 56 55" fill="none" stroke="#9a3412" stroke-width="2.2" stroke-linecap="round"/>'
             . $glassesSvg
             . '</svg>';

        $avatars["preset_" . $num] = "data:image/svg+xml;utf8," . rawurlencode($svg);
    }
    return $avatars;
}

function getUserAvatarUrl($avatarValue, $userName = "U") {
    $presets = getPresetAvatars();
    if ($avatarValue && isset($presets[$avatarValue])) {
        return $presets[$avatarValue];
    }
    if ($avatarValue && file_exists(__DIR__ . "/../" . $avatarValue)) {
        return $avatarValue;
    }
    $letter = strtoupper(mb_substr(trim($userName ?: "U"), 0, 1));
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">'
         . '<rect width="100" height="100" rx="50" fill="#286da8"/>'
         . '<text x="50" y="64" font-family="Arial,sans-serif" font-size="44" font-weight="bold" fill="#ffffff" text-anchor="middle">' . htmlspecialchars($letter) . '</text>'
         . '</svg>';
    return "data:image/svg+xml;utf8," . rawurlencode($svg);
}