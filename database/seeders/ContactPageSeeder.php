<?php

namespace Database\Seeders;

use App\Models\ContactPage;
use Illuminate\Database\Seeder;

class ContactPageSeeder extends Seeder
{
    public function run(): void
    {
        $contactPage = ContactPage::query()->firstOrCreate(
            ['id' => 1],
            [
                'meta_title' => [
                    'en' => 'Contact | Tavolato Veneto',
                    'it' => 'Contatti | Tavolato Veneto',
                    'ru' => 'Контакты | Tavolato Veneto',
                ],
                'meta_description' => [
                    'en' => 'Request specification access, samples, or collaboration details from Tavolato Veneto.',
                    'it' => 'Richiedi accesso alla specifica, campioni o dettagli di collaborazione a Tavolato Veneto.',
                    'ru' => 'Запросите доступ к спецификации, образцы или детали сотрудничества с Tavolato Veneto.',
                ],
                'image_alt' => [
                    'en' => 'Kitchen interior with Tavolato Veneto wood flooring',
                    'it' => 'Interno cucina con pavimento in legno Tavolato Veneto',
                    'ru' => 'Интерьер кухни с деревянным полом Tavolato Veneto',
                ],
                'image_path' => 'images/contact/1600x500_contact_form_luxury-residential-flooring-miami.webp',
                'info_eyebrow' => [
                    'en' => 'Contact information',
                    'it' => 'Informazioni di contatto',
                    'ru' => 'Контактная информация',
                ],
                'info_headline' => [
                    'en' => 'Request specification access.',
                    'it' => 'Richiedi accesso alla specifica.',
                    'ru' => 'Запросите доступ к спецификации.',
                ],
                'info_paragraph_one' => [
                    'en' => 'Whether you are specifying a project, requesting samples, or exploring a collaboration — we work directly with designers, architects, and builders operating at a high level of execution.',
                    'it' => 'Che tu stia specificando un progetto, richiedendo campioni o valutando una collaborazione, lavoriamo direttamente con designer, architetti e costruttori con un alto livello di esecuzione.',
                    'ru' => 'Если вы специфицируете проект, запрашиваете образцы или рассматриваете сотрудничество, мы работаем напрямую с дизайнерами, архитекторами и строителями высокого уровня исполнения.',
                ],
                'info_paragraph_two' => [
                    'en' => 'Access is structured for specification-driven residential projects. Each inquiry is reviewed to ensure alignment with our specification process and project standards.',
                    'it' => 'L’accesso e strutturato per progetti residenziali guidati dalla specifica. Ogni richiesta viene esaminata per verificare l’allineamento con il nostro processo di specifica e gli standard di progetto.',
                    'ru' => 'Доступ организован для жилых проектов, основанных на спецификации. Каждый запрос рассматривается на соответствие нашему процессу спецификации и стандартам проекта.',
                ],
                'info_email_label' => [
                    'en' => 'Email',
                    'it' => 'Email',
                    'ru' => 'Email',
                ],
                'form_eyebrow' => [
                    'en' => 'Send an inquiry',
                    'it' => 'Invia una richiesta',
                    'ru' => 'Отправить запрос',
                ],
                'form_full_name_label' => [
                    'en' => 'Full name',
                    'it' => 'Nome completo',
                    'ru' => 'Полное имя',
                ],
                'form_full_name_placeholder' => [
                    'en' => 'Your Name',
                    'it' => 'Il tuo nome',
                    'ru' => 'Ваше имя',
                ],
                'form_email_label' => [
                    'en' => 'Email address',
                    'it' => 'Indirizzo email',
                    'ru' => 'Email',
                ],
                'form_email_placeholder' => [
                    'en' => 'your@mail.com',
                    'it' => 'tua@mail.com',
                    'ru' => 'your@mail.com',
                ],
                'form_company_label' => [
                    'en' => 'Company / Studio',
                    'it' => 'Azienda / Studio',
                    'ru' => 'Компания / Студия',
                ],
                'form_company_placeholder' => [
                    'en' => 'Your Company or Studio',
                    'it' => 'La tua azienda o studio',
                    'ru' => 'Ваша компания или студия',
                ],
                'form_role_label' => [
                    'en' => 'Role',
                    'it' => 'Ruolo',
                    'ru' => 'Роль',
                ],
                'form_role_placeholder' => [
                    'en' => 'Select your profile',
                    'it' => 'Seleziona il tuo profilo',
                    'ru' => 'Выберите профиль',
                ],
                'form_profile_options' => [
                    'en' => ['Designer', 'Architect', 'Builder', 'Dealer', 'Homeowner'],
                    'it' => ['Designer', 'Architetto', 'Costruttore', 'Rivenditore', 'Proprietario'],
                    'ru' => ['Дизайнер', 'Архитектор', 'Строитель', 'Дилер', 'Владелец дома'],
                ],
                'form_project_details_label' => [
                    'en' => 'Project details',
                    'it' => 'Dettagli del progetto',
                    'ru' => 'Детали проекта',
                ],
                'form_project_details_placeholder' => [
                    'en' => 'Tell us about your project, timeline, and surfaces being specified.',
                    'it' => 'Raccontaci il progetto, le tempistiche e le superfici da specificare.',
                    'ru' => 'Расскажите о проекте, сроках и поверхностях для спецификации.',
                ],
                'form_submit_label' => [
                    'en' => 'Submit inquiry',
                    'it' => 'Invia richiesta',
                    'ru' => 'Отправить запрос',
                ],
                'form_note' => [
                    'en' => 'All inquiries are reviewed to ensure alignment with our specification process.',
                    'it' => 'Tutte le richieste vengono esaminate per verificare l’allineamento con il nostro processo di specifica.',
                    'ru' => 'Все запросы рассматриваются на соответствие нашему процессу спецификации.',
                ],
                'is_visible' => true,
            ],
        );

        $items = [
            10 => [
                'title' => [
                    'en' => 'Veneto, Italy',
                    'it' => 'Veneto, Italia',
                    'ru' => 'Венето, Италия',
                ],
                'body' => [
                    'en' => 'Precision-milled and naturally finished in Northern Italy',
                    'it' => 'Fresatura di precisione e finitura naturale nel Nord Italia',
                    'ru' => 'Точная фрезеровка и натуральная отделка на севере Италии',
                ],
            ],
            20 => [
                'title' => [
                    'en' => 'USA & International',
                    'it' => 'USA e internazionale',
                    'ru' => 'США и международно',
                ],
                'body' => [
                    'en' => 'Working with designers, architects, builders, and select dealer partners',
                    'it' => 'Collaboriamo con designer, architetti, costruttori e partner rivenditori selezionati',
                    'ru' => 'Работаем с дизайнерами, архитекторами, строителями и избранными дилерами',
                ],
            ],
            30 => [
                'title' => [
                    'en' => 'Request samples',
                    'it' => 'Richiedi campioni',
                    'ru' => 'Запросить образцы',
                ],
                'body' => [
                    'en' => 'Architectural-grade material samples with full documentation',
                    'it' => 'Campioni materici architettonici con documentazione completa',
                    'ru' => 'Архитектурные образцы материала с полной документацией',
                ],
            ],
        ];

        foreach ($items as $sortOrder => $item) {
            $contactPage->summaryItems()->firstOrCreate(
                ['sort_order' => $sortOrder],
                [...$item, 'is_visible' => true],
            );
        }
    }
}
