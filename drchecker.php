<?php
/**
 * Ahrefs DR Checker - OFFICIAL PUBLIC API V3 (No Key Required)
 * Скриптът извлича Domain Rating чрез новия публичен ендпоинт на Ahrefs.
 * Автор: W-SEO.com, 2026
 */

$domains = [
'Notepad.bg', 'BaniSpa.com', 'TopBG.org', 'remontite.info', 'Remonti.org',
    'staraplanina.eu', 'Stara-Zagora.eu', 'Pirin.biz', 'Author.bg', 'Prhub.bg',
    'kranevo.eu', 'pal.bg', 'BusinessIndustry.net', 'Nejnaikrasiva.com', 'explore-sofia.com',
    'healthouter.com', 'topblogss.com', 'uplikes.org', 'ibibo.club', 'guestpostes.com'
];

function getAhrefsDRPublic($domain) {
    $url = "https://api.ahrefs.com/v3/public/domain-rating-free?target=" . urlencode($domain);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json'
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        
        // Проверка на структурата на отговора, за да избегнем "array given" грешката
        if (isset($data['domain_rating'])) {
            if (is_array($data['domain_rating'])) {
                // Ако е масив, взимаме първия възможен ключ със стойност
                $dr = $data['domain_rating']['value'] ?? $data['domain_rating']['score'] ?? reset($data['domain_rating']);
            } else {
                $dr = $data['domain_rating'];
            }
            
            return [
                'dr' => $dr,
                'status' => 'success'
            ];
        }
    }

    return [
        'dr' => 'Грешка ' . $httpCode,
        'status' => 'failed'
    ];
}

$results = [];
foreach ($domains as $domain) {
    $results[$domain] = getAhrefsDRPublic($domain);
    
    // Пауза от 0.6 секунди, за да спазим лимита от 2 заявки/сек на публичното API
    usleep(600000); 
}
?>

<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <title>Ahrefs Public DR Checker</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 40px; color: #333; }
        .wrapper { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #2c3e50; color: #fff; padding: 15px; text-align: left; font-size: 14px; }
        td { padding: 12px 15px; border-bottom: 1px solid #eee; }
        .dr-badge { background: #3498db; color: #fff; padding: 3px 8px; border-radius: 4px; font-weight: bold; }
        .status-err { color: #e74c3c; font-size: 12px; }
    </style>
</head>
<body>

<div class="wrapper">
    <table>
        <thead>
            <tr>
                <th>Домейн</th>
                <th>Ahrefs DR</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $domain => $info): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($domain); ?></strong></td>
                    <td>
                        <span class="dr-badge">
                            <?php 
                            // Ако все пак е останал вложен масив по някаква причина, го превръщаме в текст
                            if (is_array($info['dr'])) {
                                echo htmlspecialchars(json_encode($info['dr']));
                            } else {
                                echo htmlspecialchars($info['dr']);
                            }
                            ?>
                        </span>
                        <?php if ($info['status'] === 'failed'): ?>
                            <span class="status-err"> (Проблем с връзката)</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
