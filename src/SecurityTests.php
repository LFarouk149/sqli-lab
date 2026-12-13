<?php
class SecurityTests {
    public static function renderButton(string $title, string $target, string $description, array $cases): void {
        $targetField = ltrim($target, '#');
        $payloads = [];

        foreach ($cases as $case) {
            $fields = $case['fields'];
            if (!isset($fields[$targetField])) {
                continue;
            }

            $extra = [];
            foreach ($fields as $name => $value) {
                if ($name !== $targetField) {
                    $extra['#' . $name] = $value;
                }
            }

            $payload = [
                'label' => $case['title'] . ' — Résultat attendu : ' . $case['expected'],
                'value' => $fields[$targetField],
            ];
            if ($extra !== []) {
                $payload['extra'] = $extra;
            }
            $payloads[] = $payload;
        }
        ?>
        <button class="hint-button" type="button"
                data-hint-title="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
                data-hint-target="<?= htmlspecialchars($target, ENT_QUOTES, 'UTF-8') ?>"
                data-hint="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>"
                data-hint-payloads="<?= htmlspecialchars(json_encode($payloads, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8') ?>">
            Test
        </button>
        <?php
    }
}
