<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class CodingRulesComplianceTest extends TestCase
{
    /**
     * @return list<\SplFileInfo>
     */
    private function projectFiles(string $directory): array
    {
        return array_values(array_filter(
            File::allFiles($directory),
            fn (\SplFileInfo $file): bool => ! str_contains($file->getPathname(), DIRECTORY_SEPARATOR.'filament'.DIRECTORY_SEPARATOR),
        ));
    }

    public function test_no_css_background_image_or_url_in_custom_assets_or_views(): void
    {
        $paths = array_merge(
            $this->projectFiles(resource_path('views')),
            $this->projectFiles(public_path('css')),
            $this->projectFiles(public_path('js')),
        );

        foreach ($paths as $file) {
            $content = File::get($file->getPathname());
            $relative = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname());

            $this->assertDoesNotMatchRegularExpression(
                '/background-image\s*:/i',
                $content,
                "Found forbidden CSS background-image in {$relative}",
            );

            $this->assertDoesNotMatchRegularExpression(
                '/background\s*:[^;]*url\s*\(/i',
                $content,
                "Found forbidden CSS background: url(...) in {$relative}",
            );
        }
    }

    public function test_button_tag_is_only_used_inside_form_elements(): void
    {
        $paths = array_merge(
            $this->projectFiles(resource_path('views')),
            $this->projectFiles(public_path('js')),
        );

        foreach ($paths as $file) {
            $content = File::get($file->getPathname());
            $relative = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname());

            // Strip every <form ...>...</form> block, then verify no <button remains outside forms.
            $outsideForms = preg_replace('/<form\b[^>]*>.*?<\/form>/is', '', $content);

            $this->assertDoesNotMatchRegularExpression(
                '/<button\b/i',
                (string) $outsideForms,
                "Found forbidden <button> tag outside <form> in {$relative}",
            );
        }
    }
}
