<?php

class Page
{
    private string $template;

    public function __construct(string $template)
    {
        $this->template = $template;
    }

    public function Render(array $data): string
    {
        $html = file_get_contents($this->template);

        foreach ($data as $key => $value) {
            $html = str_replace(
                '{{ ' . $key . ' }}',
                htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'),
                $html
            );
        }

        return $html;
    }
}
