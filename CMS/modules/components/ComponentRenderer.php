<?php
class ComponentRenderer
{
    public static function render(string $type, array $data = []): string
    {
        $method = 'render' . str_replace(' ', '', ucwords(str_replace('-', ' ', $type)));
        if (method_exists(self::class, $method)) {
            return self::$method($data);
        }
        return self::renderDefault($type, $data);
    }

    public static function renderPreview(string $type, array $data = []): string
    {
        $comp = ComponentRegistry::get($type);
        $name = $comp['name'] ?? $type;
        $icon = $comp['icon'] ?? 'bi-box';
        $html = self::render($type, $data);
        return <<<HTML
        <div class="builder-component-preview" data-component="{$type}">
            <div class="builder-component-toolbar">
                <span class="builder-component-icon"><i class="bi {$icon}"></i></span>
                <span class="builder-component-name">{$name}</span>
                <div class="builder-component-actions">
                    <button class="btn btn-sm btn-light builder-move-btn" title="Move"><i class="bi bi-grip-vertical"></i></button>
                    <button class="btn btn-sm btn-light builder-duplicate-btn" title="Duplicate"><i class="bi bi-copy"></i></button>
                    <button class="btn btn-sm btn-light builder-edit-btn" title="Settings"><i class="bi bi-gear"></i></button>
                    <button class="btn btn-sm btn-danger builder-delete-btn" title="Delete"><i class="bi bi-trash"></i></button>
                </div>
            </div>
            <div class="builder-component-content">
                {$html}
            </div>
        </div>
HTML;
    }

    private static function renderHeading(array $data): string
    {
        $level = $data['level'] ?? 'h2';
        $text = htmlspecialchars($data['text'] ?? 'Heading');
        $align = $data['alignment'] ?? 'left';
        $class = $data['css_class'] ?? '';
        return "<{$level} class=\"{$class}\" style=\"text-align: {$align}\">{$text}</{$level}>";
    }

    private static function renderText(array $data): string
    {
        $content = htmlspecialchars($data['content'] ?? '');
        $class = $data['css_class'] ?? '';
        return "<p class=\"{$class}\">{$content}</p>";
    }

    private static function renderRichText(array $data): string
    {
        $content = $data['content'] ?? '';
        $class = $data['css_class'] ?? '';
        return "<div class=\"{$class}\">{$content}</div>";
    }

    private static function renderQuote(array $data): string
    {
        $text = htmlspecialchars($data['text'] ?? '');
        $author = htmlspecialchars($data['author'] ?? '');
        $class = $data['css_class'] ?? '';
        $authorHtml = $author ? "<footer class=\"blockquote-footer\">{$author}</footer>" : '';
        return "<blockquote class=\"blockquote {$class}\"><p>{$text}</p>{$authorHtml}</blockquote>";
    }

    private static function renderDivider(array $data): string
    {
        $style = $data['style'] ?? 'solid';
        $color = $data['color'] ?? '#dee2e6';
        return "<hr style=\"border-top: 2px {$style} {$color};\">";
    }

    private static function renderImage(array $data): string
    {
        $src = htmlspecialchars($data['src'] ?? '');
        $alt = htmlspecialchars($data['alt'] ?? '');
        $width = $data['width'] ?? '100%';
        $align = $data['alignment'] ?? 'center';
        $class = $data['css_class'] ?? '';
        return "<div style=\"text-align: {$align};\"><img src=\"{$src}\" alt=\"{$alt}\" style=\"max-width: {$width};\" class=\"{$class}\"></div>";
    }

    private static function renderGallery(array $data): string
    {
        $images = $data['images'] ?? [];
        $cols = (int)($data['columns'] ?? 3);
        if (empty($images)) return '<p class="text-muted">No images</p>';
        $html = '<div class="row g-3">';
        foreach ($images as $img) {
            $html .= "<div class=\"col-md-" . (12 / $cols) . "\"><img src=\"" . htmlspecialchars($img) . "\" class=\"img-fluid rounded\"></div>";
        }
        return $html . '</div>';
    }

    private static function renderVideo(array $data): string
    {
        $url = $data['url'] ?? '';
        if (empty($url)) return '<p class="text-muted">No video URL</p>';
        $ratio = $data['aspect_ratio'] ?? '16:9';
        $ratioParts = explode(':', $ratio);
        $padding = count($ratioParts) === 2 ? ($ratioParts[1] / $ratioParts[0]) * 100 : 56.25;

        if (str_contains($url, 'youtube') || str_contains($url, 'youtu.be')) {
            preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]+)/', $url, $m);
            $id = $m[1] ?? '';
            $src = $id ? "https://www.youtube.com/embed/{$id}" : $url;
        } elseif (str_contains($url, 'vimeo')) {
            preg_match('/vimeo\.com\/(\d+)/', $url, $m);
            $id = $m[1] ?? '';
            $src = $id ? "https://player.vimeo.com/video/{$id}" : $url;
        } else {
            $src = $url;
        }

        return "<div style=\"position:relative;padding-bottom:{$padding}%;height:0;overflow:hidden;max-width:100%;\">
            <iframe src=\"{$src}\" style=\"position:absolute;top:0;left:0;width:100%;height:100%;border:0;\" allowfullscreen></iframe>
        </div>";
    }

    private static function renderHero(array $data): string
    {
        $title = htmlspecialchars($data['title'] ?? '');
        $subtitle = htmlspecialchars($data['subtitle'] ?? '');
        $bg = $data['background'] ?? '#4361ee';
        $color = $data['text_color'] ?? '#fff';
        $ctaText = htmlspecialchars($data['cta_text'] ?? '');
        $ctaUrl = htmlspecialchars($data['cta_url'] ?? '#');
        $height = $data['height'] ?? '400px';
        $cta = $ctaText ? "<a href=\"{$ctaUrl}\" class=\"btn btn-light btn-lg mt-3\">{$ctaText}</a>" : '';
        return "<div style=\"background:{$bg};color:{$color};height:{$height};display:flex;align-items:center;justify-content:center;text-align:center;padding:40px;\">
            <div><h1 style=\"color:{$color};\">{$title}</h1><p style=\"font-size:1.2rem;\">{$subtitle}</p>{$cta}</div>
        </div>";
    }

    private static function renderBanner(array $data): string
    {
        $image = htmlspecialchars($data['image'] ?? '');
        $text = htmlspecialchars($data['text'] ?? '');
        $overlay = $data['overlay'] ?? 'rgba(0,0,0,0.4)';
        return "<div style=\"position:relative;background:{$overlay};min-height:200px;display:flex;align-items:center;justify-content:center;\">
            <img src=\"{$image}\" style=\"position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:-1;\">
            <h2 style=\"color:#fff;z-index:1;\">{$text}</h2>
        </div>";
    }

    private static function renderRow(array $data): string
    {
        $class = $data['css_class'] ?? '';
        $useContainer = !empty($data['container']);
        $wrapper = $useContainer ? 'container' : 'container-fluid';
        return "<div class=\"{$wrapper} {$class}\" data-builder-row>";
    }

    private static function renderColumn(array $data): string
    {
        $width = $data['width'] ?? 'col-md-6';
        $class = $data['css_class'] ?? '';
        return "<div class=\"{$width} {$class}\" data-builder-column>";
    }

    private static function renderTabs(array $data): string
    {
        $tabs = $data['tabs'] ?? [];
        if (empty($tabs)) return '<p class="text-muted">No tabs defined</p>';
        $html = '<ul class="nav nav-tabs" id="tabGroup" role="tablist">';
        foreach ($tabs as $i => $tab) {
            $active = $i === 0 ? 'active' : '';
            $html .= "<li class=\"nav-item\"><a class=\"nav-link {$active}\" data-bs-toggle=\"tab\" href=\"#tab{$i}\">" . htmlspecialchars($tab['title'] ?? 'Tab') . "</a></li>";
        }
        $html .= '</ul><div class="tab-content mt-3">';
        foreach ($tabs as $i => $tab) {
            $active = $i === 0 ? 'show active' : '';
            $html .= "<div class=\"tab-pane fade {$active}\" id=\"tab{$i}\">" . ($tab['content'] ?? '') . "</div>";
        }
        return $html . '</div>';
    }

    private static function renderAccordion(array $data): string
    {
        $items = $data['items'] ?? [];
        if (empty($items)) return '<p class="text-muted">No items</p>';
        $html = '<div class="accordion" id="accordionGroup">';
        foreach ($items as $i => $item) {
            $show = $i === 0 ? 'show' : '';
            $collapsed = $i === 0 ? '' : 'collapsed';
            $html .= "<div class=\"accordion-item\">
                <h2 class=\"accordion-header\"><button class=\"accordion-button {$collapsed}\" data-bs-toggle=\"collapse\" data-bs-target=\"#acc{$i}\">" . htmlspecialchars($item['title'] ?? '') . "</button></h2>
                <div id=\"acc{$i}\" class=\"accordion-collapse collapse {$show}\" data-bs-parent=\"#accordionGroup\"><div class=\"accordion-body\">" . ($item['content'] ?? '') . "</div></div>
            </div>";
        }
        return $html . '</div>';
    }

    private static function renderCard(array $data): string
    {
        $image = $data['image'] ? "<img src=\"" . htmlspecialchars($data['image']) . "\" class=\"card-img-top\">" : '';
        $title = htmlspecialchars($data['title'] ?? '');
        $text = htmlspecialchars($data['text'] ?? '');
        $linkText = htmlspecialchars($data['link_text'] ?? '');
        $link = htmlspecialchars($data['link'] ?? '#');
        $btn = $linkText ? "<a href=\"{$link}\" class=\"btn btn-primary mt-2\">{$linkText}</a>" : '';
        $body = ($title || $text || $btn) ? "<div class=\"card-body\">" . ($title ? "<h5>{$title}</h5>" : "") . ($text ? "<p>{$text}</p>" : "") . $btn . "</div>" : '';
        return "<div class=\"card\">{$image}{$body}</div>";
    }

    private static function renderContactForm(array $data): string
    {
        $submitText = htmlspecialchars($data['submit_text'] ?? 'Send Message');
        $email = htmlspecialchars($data['email'] ?? '');
        return '<form class="contact-form" method="post" action="/contact">
            <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Your Name" required></div>
            <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Your Email" required></div>
            <div class="mb-3"><textarea name="message" class="form-control" rows="4" placeholder="Your Message" required></textarea></div>
            <button type="submit" class="btn btn-primary">' . $submitText . '</button>
        </form>';
    }

    private static function renderTestimonials(array $data): string
    {
        $items = $data['items'] ?? [];
        if (empty($items)) return '<p class="text-muted">No testimonials</p>';
        $html = '<div class="row g-4">';
        foreach ($items as $item) {
            $avatar = $item['avatar'] ? "<img src=\"" . htmlspecialchars($item['avatar']) . "\" class=\"rounded-circle mb-2\" width=\"60\">" : '<div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-2" style="width:60px;height:60px;"><i class="bi bi-person fs-3"></i></div>';
            $html .= "<div class=\"col-md-6\"><div class=\"card h-100 border-0 shadow-sm\"><div class=\"card-body text-center\">{$avatar}<p class=\"card-text\">\"" . htmlspecialchars($item['text'] ?? '') . "\"</p><h6>" . htmlspecialchars($item['name'] ?? '') . "</h6><small class=\"text-muted\">" . htmlspecialchars($item['role'] ?? '') . "</small></div></div></div>";
        }
        return $html . '</div>';
    }

    private static function renderPricing(array $data): string
    {
        $plans = $data['plans'] ?? [];
        if (empty($plans)) return '<p class="text-muted">No plans</p>';
        $html = '<div class="row g-4">';
        foreach ($plans as $plan) {
            $features = '';
            foreach ($plan['features'] ?? [] as $f) {
                $features .= "<li><i class=\"bi bi-check-circle text-success me-2\"></i>" . htmlspecialchars($f) . "</li>";
            }
            $html .= "<div class=\"col-md-6 col-lg-4\"><div class=\"card text-center border-0 shadow-sm h-100\"><div class=\"card-body\">
                <h5>" . htmlspecialchars($plan['name'] ?? '') . "</h5>
                <h2 class=\"fw-bold\">" . htmlspecialchars($plan['price'] ?? '') . "</h2>
                <ul class=\"list-unstyled mt-3\">{$features}</ul>
                <a href=\"#\" class=\"btn btn-primary mt-3\">" . htmlspecialchars($plan['cta'] ?? 'Choose') . "</a>
            </div></div></div>";
        }
        return $html . '</div>';
    }

    private static function renderFaq(array $data): string
    {
        $items = $data['items'] ?? [];
        if (empty($items)) return '<p class="text-muted">No FAQ items</p>';
        $html = '<div class="accordion" id="faqAccordion">';
        foreach ($items as $i => $item) {
            $show = $i === 0 ? 'show' : '';
            $collapsed = $i === 0 ? '' : 'collapsed';
            $html .= "<div class=\"accordion-item\"><h2 class=\"accordion-header\"><button class=\"accordion-button {$collapsed}\" data-bs-toggle=\"collapse\" data-bs-target=\"#faq{$i}\">" . htmlspecialchars($item['question'] ?? '') . "</button></h2><div id=\"faq{$i}\" class=\"accordion-collapse collapse {$show}\" data-bs-parent=\"#faqAccordion\"><div class=\"accordion-body\">" . htmlspecialchars($item['answer'] ?? '') . "</div></div></div>";
        }
        return $html . '</div>';
    }

    private static function renderTeam(array $data): string
    {
        $members = $data['members'] ?? [];
        if (empty($members)) return '<p class="text-muted">No team members</p>';
        $html = '<div class="row g-4">';
        foreach ($members as $member) {
            $html .= "<div class=\"col-md-4 text-center\"><div class=\"card border-0 shadow-sm h-100\"><div class=\"card-body\">
                <div class=\"rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3\" style=\"width:80px;height:80px;\"><i class=\"bi bi-person-fill fs-1 text-primary\"></i></div>
                <h5>" . htmlspecialchars($member['name'] ?? '') . "</h5><p class=\"text-muted\">" . htmlspecialchars($member['role'] ?? '') . "</p><small>" . htmlspecialchars($member['bio'] ?? '') . "</small>
            </div></div></div>";
        }
        return $html . '</div>';
    }

    private static function renderServices(array $data): string
    {
        $services = $data['services'] ?? [];
        if (empty($services)) return '<p class="text-muted">No services</p>';
        $html = '<div class="row g-4">';
        foreach ($services as $service) {
            $icon = $service['icon'] ?? 'bi-star';
            $html .= "<div class=\"col-md-4 text-center\"><div class=\"card border-0 h-100\"><div class=\"card-body\">
                <i class=\"bi {$icon} fs-1 text-primary\"></i>
                <h5 class=\"mt-2\">" . htmlspecialchars($service['title'] ?? '') . "</h5><p>" . htmlspecialchars($service['description'] ?? '') . "</p>
            </div></div></div>";
        }
        return $html . '</div>';
    }

    private static function renderCustomHtml(array $data): string
    {
        return $data['html'] ?? '';
    }

    private static function renderSpacer(array $data): string
    {
        $height = $data['height'] ?? '40px';
        return "<div style=\"height:{$height};\"></div>";
    }

    private static function renderDefault(string $type, array $data): string
    {
        return "<!-- Component: {$type} -->";
    }
}
