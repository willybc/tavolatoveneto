<?php

namespace Database\Seeders;

use App\Models\TradeHowItWorksItem;
use Illuminate\Database\Seeder;

class TradeHowItWorksItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            10 => [
                'display_number' => '01',
                'title' => [
                    'en' => "Trade\ninquiry",
                    'it' => "Richiesta\ntrade",
                    'ru' => "Trade\nзапрос",
                ],
                'body' => [
                    'en' => 'Submit your request with project details. We confirm alignment and connect you with a specification partner.',
                    'it' => 'Invia la tua richiesta con i dettagli del progetto. Confermiamo l’allineamento e ti colleghiamo a un partner di specifica.',
                    'ru' => 'Отправьте запрос с деталями проекта. Мы подтверждаем соответствие и связываем вас с партнером по спецификации.',
                ],
            ],
            20 => [
                'display_number' => '02',
                'title' => [
                    'en' => "Sample &\nspecification",
                    'it' => "Campioni e\nspecifica",
                    'ru' => "Образцы и\nспецификация",
                ],
                'body' => [
                    'en' => 'Material samples and full technical documentation provided.',
                    'it' => 'Campioni materiali e documentazione tecnica completa forniti.',
                    'ru' => 'Предоставляются образцы материала и полная техническая документация.',
                ],
            ],
            30 => [
                'display_number' => '03',
                'title' => [
                    'en' => "Project\ncoordination",
                    'it' => "Coordinamento\ndel progetto",
                    'ru' => "Координация\nпроекта",
                ],
                'body' => [
                    'en' => 'Custom formats and all applications coordinated as a unified system.',
                    'it' => 'Formati personalizzati e tutte le applicazioni coordinate come sistema unificato.',
                    'ru' => 'Индивидуальные форматы и все применения координируются как единая система.',
                ],
            ],
            40 => [
                'display_number' => '04',
                'title' => [
                    'en' => "Production &\ndelivery",
                    'it' => "Produzione e\nconsegna",
                    'ru' => "Производство и\nдоставка",
                ],
                'body' => [
                    'en' => 'Produced in Italy, naturally dried, and delivered ready for installation.',
                    'it' => 'Prodotto in Italia, essiccato naturalmente e consegnato pronto per la posa.',
                    'ru' => 'Произведено в Италии, с естественной сушкой и доставлено готовым к монтажу.',
                ],
            ],
        ];

        foreach ($items as $sortOrder => $item) {
            TradeHowItWorksItem::query()->firstOrCreate(
                ['sort_order' => $sortOrder],
                [...$item, 'trade_how_it_works_id' => 1, 'is_visible' => true],
            );
        }
    }
}
