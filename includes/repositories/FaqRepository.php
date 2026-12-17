<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';

final class FaqRepository
{
    public static function forScope(string $scope, ?int $resortId = null): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                if ($resortId !== null) {
                    $stmt = $pdo->prepare('SELECT * FROM `faqs` WHERE `scope` = ? AND `resort_id` = ? AND `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC');
                    $stmt->execute([$scope, $resortId]);
                } else {
                    $stmt = $pdo->prepare('SELECT * FROM `faqs` WHERE `scope` = ? AND `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC');
                    $stmt->execute([$scope]);
                }
                $rows = $stmt->fetchAll();
                if ($rows !== []) {
                    return $rows;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN FaqRepo::forScope] ' . $e->getMessage());
            }
        }

        if ($scope === 'home') {
            return [
                ['question' => 'Where is Jawai?', 'answer' => 'Jawai is in Pali district, Rajasthan, between Udaipur and Jodhpur, around Jawai Bandh, a large dam and reservoir.'],
                ['question' => 'How do I book a stay at ÉLAN?', 'answer' => 'Send us your dates on WhatsApp. We reply with availability, room options and prices. There is no account or long form to fill in.'],
                ['question' => 'Can you arrange a leopard safari?', 'answer' => 'Yes. Ask when you book and we will suggest timings for your dates. [Confirm what is included in each stay.]'],
                ['question' => 'Which airport is nearest to Jawai?', 'answer' => 'Udaipur and Jodhpur airports are the usual choices, followed by a drive of about [x] hours.'],
            ];
        }

        return [];
    }

    public static function featuredTestimonial(?int $resortId = null): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                if ($resortId !== null) {
                    $stmt = $pdo->prepare('SELECT * FROM `testimonials` WHERE `resort_id` = ? AND `is_active` = 1 ORDER BY `is_featured` DESC, `sort_order` ASC LIMIT 1');
                    $stmt->execute([$resortId]);
                } else {
                    $stmt = $pdo->query('SELECT * FROM `testimonials` WHERE `is_active` = 1 ORDER BY `is_featured` DESC, `sort_order` ASC LIMIT 1');
                }
                $row = $stmt->fetch();
                if (is_array($row)) {
                    return $row;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN FaqRepo::featuredTestimonial] ' . $e->getMessage());
            }
        }

        return [
            'guest_name' => '[Guest first name]',
            'guest_city' => '[city]',
            'source_label' => 'Google review',
            'quote' => '[A real review, copied word for word from Google.]',
        ];
    }
}
