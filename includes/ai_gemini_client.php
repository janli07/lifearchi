<?php


function generate_ai_insights(array $payload): array
{
    $apiKey = getenv('GEMINI_API_KEY');
    if (!$apiKey) {
        $fallback = "AI insights are not available because no Gemini API key is configured. "
                  . "You can still review the numeric trends above to understand how energy, budget, "
                  . "time and goal progress change week by week.";
        return [$fallback, $fallback];
    }

    // Decide tone: more wellness‑oriented for obvious health / weight decisions
    $decisionType  = $payload['decision']['type']   ?? '';
    $decisionTitle = $payload['decision']['title']  ?? '';
    $isHealth = str_contains(strtolower((string)$decisionType), 'health')
        || str_contains(strtolower((string)$decisionTitle), 'weight');

    $systemInstructions = $isHealth
        ? "You are a warm, supportive wellness and lifestyle coach (NOT a doctor). "
          . "You help people interpret simulated energy, budget, time, and goal‑progress numbers "
          . "around health decisions, like weight loss or fitness. "
          . "You avoid medical, diagnostic, or treatment advice.\n\n"
          . "You MUST respond ONLY with valid JSON, nothing else. "
          . "The JSON must have exactly two string fields: 'proceed_insight' and 'dont_proceed_insight'. "
          . "Explain the trade‑offs between energy, budget, time, and goal progress. "
          . "Use a supportive, encouraging tone."
        : "You are a friendly life‑strategy coach. "
          . "You help people interpret simulated energy, budget, time, and goal‑progress numbers "
          . "around life decisions (career, finance, lifestyle, etc.). "
          . "You avoid legal, financial, or medical advice.\n\n"
          . "You MUST respond ONLY with valid JSON, nothing else. "
          . "The JSON must have exactly two string fields: 'proceed_insight' and 'dont_proceed_insight'. "
          . "Explain the trade‑offs between energy, budget, time, and goal progress. "
          . "Use clear, practical, encouraging language.";

    // The payload (already assembled by caller) is embedded as JSON text for the model
    $payloadJson = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $userText =
        "Here is the structured data about the user and this decision as JSON:\n\n" .
        $payloadJson . "\n\n" .
        "From this data, you must produce JSON like:\n" .
        "{\n" .
        '  "proceed_insight": "Long explanation for the scenario where the person proceeds with the decision...",' . "\n" .
        '  "dont_proceed_insight": "Long explanation for the scenario where the person does NOT proceed..."' . "\n" .
        "}\n\n" .
        "Guidelines:\n" .
        "- Interpret what the numbers mean in simple language.\n" .
        "- Explain trade‑offs between energy, budget, time, and goal progress.\n" .
        "- Offer several friendly, concrete next steps.\n" .
        "- For health / weight topics, be supportive but avoid medical advice.";

    // Build Gemini generateContent request body
    $requestBody = [
        'contents' => [
            [
                // Gemini primarily cares about parts; role is optional but included for clarity.
                'role'  => 'user',
                'parts' => [
                    ['text' => $systemInstructions],
                    ['text' => $userText],
                ],
            ],
        ],
    ];

    $model = 'gemini-1.5-flash'; // You can switch to gemini-1.5-pro if desired
    $url   = 'https://generativelanguage.googleapis.com/v1beta/models/'
           . $model
           . ':generateContent?key=' . urlencode($apiKey);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json; charset=utf-8',
        ],
        CURLOPT_POSTFIELDS     => json_encode($requestBody),
        CURLOPT_TIMEOUT        => 25,
    ]);

    $raw      = curl_exec($ch);
    $curlErr  = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($curlErr || $raw === false || $httpCode < 200 || $httpCode >= 300) {
        $fallback = "We couldn't generate AI insights right now. "
                  . "Use the metrics above (energy, budget, time and goal progress) as your guide and check back later.";
        return [$fallback, $fallback];
    }

    $data = json_decode($raw, true);
    if (!is_array($data) || empty($data['candidates'][0]['content']['parts'][0]['text'])) {
        $fallback = "We couldn't generate AI insights right now. "
                  . "Use the metrics above (energy, budget, time and goal progress) as your guide and check back later.";
        return [$fallback, $fallback];
    }

    $jsonText = $data['candidates'][0]['content']['parts'][0]['text'];
    $insights = json_decode($jsonText, true);

    if (
        !is_array($insights) ||
        !isset($insights['proceed_insight'], $insights['dont_proceed_insight']) ||
        !is_string($insights['proceed_insight']) ||
        !is_string($insights['dont_proceed_insight'])
    ) {
        $fallback = "We couldn't generate AI insights right now. "
                  . "Use the metrics above (energy, budget, time and goal progress) as your guide and check back later.";
        return [$fallback, $fallback];
    }

    $proceed = trim($insights['proceed_insight']);
    $dont    = trim($insights['dont_proceed_insight']);

    if ($proceed === '' || $dont === '') {
        $fallback = "AI insights are currently empty. "
                  . "Review the weekly cards and summary metrics to compare the scenarios.";
        return [$fallback, $fallback];
    }

    return [$proceed, $dont];
}



