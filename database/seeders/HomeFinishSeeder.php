<?php

namespace Database\Seeders;

use App\Models\HomeFinish;
use Illuminate\Database\Seeder;

class HomeFinishSeeder extends Seeder
{
    public function run(): void
    {
        HomeFinish::query()->updateOrCreate([], [
            'eyebrow' => [
                'en' => 'The Finish',
                'it' => 'La finitura',
                'ru' => 'Покрытие',
            ],
            'headline_first' => [
                'en' => 'Naturally',
                'it' => 'Legno',
                'ru' => 'Древесина',
            ],
            'headline_emphasis' => [
                'en' => 'dried',
                'it' => 'essiccato',
                'ru' => 'естественной',
            ],
            'headline_rest' => [
                'en' => ' wood floors designed to age gracefully',
                'it' => ' progettati per invecchiare con grazia',
                'ru' => ' полы, созданные для благородного старения',
            ],
            'body' => [
                'en' => "The finish becomes part of the material itself—\nnot a surface layer that wears away.\nDesigned for long-term performance in real environment.",
                'it' => "La finitura diventa parte del materiale stesso,\nnon uno strato superficiale che si consuma.\nProgettata per prestazioni a lungo termine in ambienti reali.",
                'ru' => "Покрытие становится частью самого материала,\nа не поверхностным слоем, который стирается.\nСоздано для долгосрочной эксплуатации в реальных интерьерах.",
            ],
            'process_headline' => [
                'en' => 'A naturally dried process - never UV-cured',
                'it' => 'Un processo essiccato naturalmente - mai UV',
                'ru' => 'Процесс естественной сушки - без UV-отверждения',
            ],
            'process_body' => [
                'en' => "A slow-curing process that allows the finish to penetrate the wood fiber- becoming part of the material rather than sitting on the surface.\n\n— No rigid UV-cured surface film\n— More consistent appearance over time\n— Greater resistance to stains and everyday wear",
                'it' => "Un processo di lenta essiccazione che permette alla finitura di penetrare nella fibra del legno, diventando parte del materiale invece di restare in superficie.\n\n— Nessun film superficiale rigido UV\n— Aspetto piu coerente nel tempo\n— Maggiore resistenza a macchie e usura quotidiana",
                'ru' => "Медленный процесс отверждения позволяет покрытию проникать в волокна древесины и становиться частью материала, а не оставаться на поверхности.\n\n— Без жесткой UV-пленки на поверхности\n— Более стабильный внешний вид со временем\n— Выше устойчивость к пятнам и ежедневному износу",
            ],
            'features' => [
                'en' => [
                    'Naturally dried - not UV-cured',
                    'No artificial surface film',
                    'Predictable long-term performance',
                    'Suitable for demanding environments',
                ],
                'it' => [
                    'Essiccato naturalmente, non polimerizzato UV',
                    'Nessuna pellicola superficiale artificiale',
                    'Prestazioni prevedibili nel lungo periodo',
                    'Adatto ad ambienti esigenti',
                ],
                'ru' => [
                    'Естественная сушка, без UV-отверждения',
                    'Без искусственной поверхностной пленки',
                    'Предсказуемая долгосрочная эксплуатация',
                    'Подходит для требовательных интерьеров',
                ],
            ],
        ]);
    }
}
