<?php
// ১. আপনার স্ক্রিনশট থেকে পাওয়া লেটেস্ট টোকেন
$botToken = "8634683341:AAFpYeygAjDzkS7jU-eVmm7C2KhLoGe7AHc";
$website = "https://api.telegram.org/bot".$botToken;

// ২. টেলিগ্রাম থেকে আসা তথ্য গ্রহণ করা
$content = file_get_contents("php://input");
$update = json_decode($content, TRUE);

if (isset($update["message"])) {
    $chatId = $update["message"]["chat"]["id"];
    $text = $update["message"]["text"];
    $firstName = $update["message"]["from"]["first_name"];

    // যদি ইউজার /start কমান্ড দেয়
    if ($text == "/start") {
        
        $image = "https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEj01xyz2OcEhUrv1gBWTa2_T5v7uud85fGQoYCxavy8wA8LMIf29NSlYZC6FAHHsgCAxvmSrgUtPeiUi9q4fQ3TSc0THqaDKmCX1f5Q-q3b36bBwDmUOLHG88qxjFnOg4moadq9CU5oaWsaS6TUYQzq4JfWs6Pmq79O5cAV46aP3idQCKiBAGKWawQEDAo/s1536/file_00000000cd6c7207a3622f743c1dda9c.png";
        $playLink = "https://t.me/wingoldx_bot/refer";
        
        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => '🎮 Play Now', 'url' => $playLink]
                ]
            ]
        ];

        $post_fields = [
            'chat_id'   => $chatId,
            'photo'     => $image,
            'caption'   => "<b>Hello $firstName, Welcome to WinGoldX!</b>\n\nPlay the addictive Water Sort Puzzle game and earn real money! Withdraw via Binance & PayPal. 💰🎮।",
            'parse_mode' => 'HTML',
            'reply_markup' => json_encode($keyboard)
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $website . "/sendPhoto");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        curl_close($ch);
    }
}
?>
