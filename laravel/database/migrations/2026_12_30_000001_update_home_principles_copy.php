<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->replaceCopy([
            'principlesHeading' => ['Technical purpose.', 'Engineering excellence.'],
            'principlesAccentHeading' => ['Human value.', 'Lasting impact.'],
            'principlesIntro' => [
                'GECO Africa’s vision, objective and motto guide the company’s work and the way it serves clients.',
                'Our vision, objective and motto reflect our commitment to sound engineering, dependable delivery and lasting value for every project.',
            ],
            'companyPrinciples' => [
                [
                    'A premier engineering voice' => 'A trusted engineering partner',
                    'To become a premier Rwandan, African and international think tank on geotechnical engineering, infrastructure projects and service provision.' => 'To be a leading Rwandan engineering consultancy, delivering geotechnical, infrastructure and construction solutions in Rwanda and beyond.',
                ],
                [
                    'Quality that serves society' => 'Reliable engineering delivery',
                    'To improve society through the quality of our work, and spread our technical expertise and human values to the whole world.' => 'To deliver technically sound, practical and cost-conscious services that help clients plan, design and build safe, durable infrastructure.',
                ],
            ],
        ]);
    }

    public function down(): void
    {
        $this->replaceCopy([
            'principlesHeading' => ['Engineering excellence.', 'Technical purpose.'],
            'principlesAccentHeading' => ['Lasting impact.', 'Human value.'],
            'principlesIntro' => [
                'Our vision, objective and motto reflect our commitment to sound engineering, dependable delivery and lasting value for every project.',
                'GECO Africa’s vision, objective and motto guide the company’s work and the way it serves clients.',
            ],
            'companyPrinciples' => [
                [
                    'A trusted engineering partner' => 'A premier engineering voice',
                    'To be a leading Rwandan engineering consultancy, delivering geotechnical, infrastructure and construction solutions in Rwanda and beyond.' => 'To become a premier Rwandan, African and international think tank on geotechnical engineering, infrastructure projects and service provision.',
                ],
                [
                    'Reliable engineering delivery' => 'Quality that serves society',
                    'To deliver technically sound, practical and cost-conscious services that help clients plan, design and build safe, durable infrastructure.' => 'To improve society through the quality of our work, and spread our technical expertise and human values to the whole world.',
                ],
            ],
        ]);
    }

    private function replaceCopy(array $replacements): void
    {
        $pageId = DB::table('cms_pages')->where('page_key', 'home')->value('id');
        if ($pageId === null) {
            return;
        }

        foreach (DB::table('cms_page_translations')->where('page_id', $pageId)->get() as $translation) {
            $changed = false;
            foreach (['draft_fields', 'published_fields'] as $column) {
                if ($translation->{$column} === null) {
                    continue;
                }

                $fields = json_decode($translation->{$column}, true);
                if (! is_array($fields)) {
                    continue;
                }

                foreach (['principlesHeading', 'principlesAccentHeading', 'principlesIntro'] as $key) {
                    [$old, $new] = $replacements[$key];
                    if (($fields[$key] ?? null) === $old) {
                        $fields[$key] = $new;
                        $changed = true;
                    }
                }

                foreach ($fields['companyPrinciples'] ?? [] as $index => $principle) {
                    if (! is_array($principle) || ! isset($replacements['companyPrinciples'][$index])) {
                        continue;
                    }

                    foreach (['title', 'text'] as $key) {
                        foreach ($replacements['companyPrinciples'][$index] as $old => $new) {
                            if (($principle[$key] ?? null) === $old) {
                                $fields['companyPrinciples'][$index][$key] = $new;
                                $changed = true;
                            }
                        }
                    }
                }

                $translation->{$column} = json_encode($fields, JSON_THROW_ON_ERROR);
            }

            if ($changed) {
                DB::table('cms_page_translations')->where('id', $translation->id)->update([
                    'draft_fields' => $translation->draft_fields,
                    'published_fields' => $translation->published_fields,
                    'updated_at' => now(),
                ]);
            }
        }
    }
};
