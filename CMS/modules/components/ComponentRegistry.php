<?php
class ComponentRegistry
{
    private static array $components = [];
    private static bool $initialized = false;

    public static function init(): void
    {
        if (self::$initialized) return;

        self::$components = [
            // Content Components
            'heading' => [
                'name' => 'Heading',
                'category' => 'content',
                'icon' => 'bi-type-h1',
                'description' => 'Section heading with customizable size',
                'defaults' => [
                    'text' => 'Heading Text',
                    'level' => 'h2',
                    'alignment' => 'left',
                    'css_class' => '',
                ],
                'settings' => [
                    ['key' => 'text', 'label' => 'Text', 'type' => 'text'],
                    ['key' => 'level', 'label' => 'Level', 'type' => 'select', 'options' => ['h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4']],
                    ['key' => 'alignment', 'label' => 'Alignment', 'type' => 'select', 'options' => ['left' => 'Left', 'center' => 'Center', 'right' => 'Right']],
                ],
            ],
            'text' => [
                'name' => 'Text Block',
                'category' => 'content',
                'icon' => 'bi-fonts',
                'description' => 'Simple text paragraph',
                'defaults' => [
                    'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                    'css_class' => '',
                ],
                'settings' => [
                    ['key' => 'content', 'label' => 'Content', 'type' => 'textarea'],
                ],
            ],
            'rich-text' => [
                'name' => 'Rich Text',
                'category' => 'content',
                'icon' => 'bi-text-paragraph',
                'description' => 'Rich formatted text content',
                'defaults' => [
                    'content' => '<p>Rich text content goes here.</p>',
                    'css_class' => '',
                ],
                'settings' => [
                    ['key' => 'content', 'label' => 'Content', 'type' => 'richtext'],
                ],
            ],
            'quote' => [
                'name' => 'Quote',
                'category' => 'content',
                'icon' => 'bi-quote',
                'description' => 'Blockquote with attribution',
                'defaults' => [
                    'text' => 'This is a quote.',
                    'author' => 'Author Name',
                    'css_class' => '',
                ],
                'settings' => [
                    ['key' => 'text', 'label' => 'Quote Text', 'type' => 'textarea'],
                    ['key' => 'author', 'label' => 'Author', 'type' => 'text'],
                ],
            ],
            'divider' => [
                'name' => 'Divider',
                'category' => 'content',
                'icon' => 'bi-hr',
                'description' => 'Horizontal separator line',
                'defaults' => ['style' => 'solid', 'color' => '#dee2e6'],
                'settings' => [
                    ['key' => 'style', 'label' => 'Style', 'type' => 'select', 'options' => ['solid' => 'Solid', 'dashed' => 'Dashed', 'dotted' => 'Dotted']],
                ],
            ],

            // Media Components
            'image' => [
                'name' => 'Image',
                'category' => 'media',
                'icon' => 'bi-image',
                'description' => 'Single image with alt text',
                'defaults' => [
                    'src' => 'https://via.placeholder.com/800x400',
                    'alt' => 'Image description',
                    'width' => '100%',
                    'alignment' => 'center',
                    'css_class' => '',
                ],
                'settings' => [
                    ['key' => 'src', 'label' => 'Image URL', 'type' => 'text'],
                    ['key' => 'alt', 'label' => 'Alt Text', 'type' => 'text'],
                    ['key' => 'alignment', 'label' => 'Alignment', 'type' => 'select', 'options' => ['left' => 'Left', 'center' => 'Center', 'right' => 'Right']],
                ],
            ],
            'gallery' => [
                'name' => 'Gallery',
                'category' => 'media',
                'icon' => 'bi-images',
                'description' => 'Image gallery grid',
                'defaults' => [
                    'images' => [
                        'https://via.placeholder.com/300x200',
                        'https://via.placeholder.com/300x200',
                        'https://via.placeholder.com/300x200',
                    ],
                    'columns' => 3,
                ],
                'settings' => [
                    ['key' => 'columns', 'label' => 'Columns', 'type' => 'number'],
                ],
            ],
            'video' => [
                'name' => 'Video',
                'category' => 'media',
                'icon' => 'bi-play-circle',
                'description' => 'Embedded video (YouTube/Vimeo)',
                'defaults' => ['url' => '', 'aspect_ratio' => '16:9'],
                'settings' => [
                    ['key' => 'url', 'label' => 'Video URL', 'type' => 'text'],
                    ['key' => 'aspect_ratio', 'label' => 'Aspect Ratio', 'type' => 'select', 'options' => ['16:9' => '16:9', '4:3' => '4:3', '1:1' => '1:1']],
                ],
            ],
            'hero' => [
                'name' => 'Hero Section',
                'category' => 'media',
                'icon' => 'bi-window-stack',
                'description' => 'Full-width banner with heading and CTA',
                'defaults' => [
                    'title' => 'Welcome',
                    'subtitle' => 'Your tagline here',
                    'background' => '#4361ee',
                    'text_color' => '#ffffff',
                    'cta_text' => 'Get Started',
                    'cta_url' => '#',
                    'height' => '400px',
                ],
                'settings' => [
                    ['key' => 'title', 'label' => 'Title', 'type' => 'text'],
                    ['key' => 'subtitle', 'label' => 'Subtitle', 'type' => 'text'],
                    ['key' => 'background', 'label' => 'Background Color', 'type' => 'color'],
                    ['key' => 'text_color', 'label' => 'Text Color', 'type' => 'color'],
                    ['key' => 'cta_text', 'label' => 'CTA Button Text', 'type' => 'text'],
                    ['key' => 'cta_url', 'label' => 'CTA Button URL', 'type' => 'text'],
                    ['key' => 'height', 'label' => 'Height', 'type' => 'text'],
                ],
            ],
            'banner' => [
                'name' => 'Banner',
                'category' => 'media',
                'icon' => 'bi-card-image',
                'description' => 'Image banner with overlay text',
                'defaults' => [
                    'image' => 'https://via.placeholder.com/1200x300',
                    'text' => 'Banner Text',
                    'overlay' => 'rgba(0,0,0,0.4)',
                ],
                'settings' => [
                    ['key' => 'image', 'label' => 'Image URL', 'type' => 'text'],
                    ['key' => 'text', 'label' => 'Text', 'type' => 'text'],
                    ['key' => 'overlay', 'label' => 'Overlay Color', 'type' => 'text'],
                ],
            ],

            // Layout Components
            'row' => [
                'name' => 'Row',
                'category' => 'layout',
                'icon' => 'bi-justify',
                'description' => 'Layout row that holds columns',
                'defaults' => ['css_class' => '', 'container' => true],
                'settings' => [
                    ['key' => 'container', 'label' => 'Use Container', 'type' => 'select', 'options' => ['1' => 'Yes', '0' => 'Full Width']],
                ],
                'is_container' => true,
            ],
            'column' => [
                'name' => 'Column',
                'category' => 'layout',
                'icon' => 'bi-columns',
                'description' => 'Column inside a row',
                'defaults' => ['width' => 'col-md-6', 'css_class' => ''],
                'settings' => [
                    ['key' => 'width', 'label' => 'Width', 'type' => 'select', 'options' => ['col-md-12' => 'Full', 'col-md-6' => '1/2', 'col-md-4' => '1/3', 'col-md-3' => '1/4', 'col-md-8' => '2/3', 'col-md-9' => '3/4']],
                ],
                'is_container' => true,
            ],
            'tabs' => [
                'name' => 'Tabs',
                'category' => 'layout',
                'icon' => 'bi-layers',
                'description' => 'Tabbed content section',
                'defaults' => [
                    'tabs' => [
                        ['title' => 'Tab 1', 'content' => 'Content 1'],
                        ['title' => 'Tab 2', 'content' => 'Content 2'],
                        ['title' => 'Tab 3', 'content' => 'Content 3'],
                    ],
                ],
                'settings' => [
                    ['key' => 'tabs', 'label' => 'Tabs (JSON)', 'type' => 'textarea'],
                ],
            ],
            'accordion' => [
                'name' => 'Accordion',
                'category' => 'layout',
                'icon' => 'bi-arrows-expand',
                'description' => 'Expandable accordion items',
                'defaults' => [
                    'items' => [
                        ['title' => 'Item 1', 'content' => 'Content 1'],
                        ['title' => 'Item 2', 'content' => 'Content 2'],
                    ],
                ],
                'settings' => [
                    ['key' => 'items', 'label' => 'Items (JSON)', 'type' => 'textarea'],
                ],
            ],
            'card' => [
                'name' => 'Card',
                'category' => 'layout',
                'icon' => 'bi-card-text',
                'description' => 'Content card with image, title, text',
                'defaults' => [
                    'image' => '',
                    'title' => 'Card Title',
                    'text' => 'Card content goes here.',
                    'link' => '#',
                    'link_text' => 'Learn More',
                ],
                'settings' => [
                    ['key' => 'image', 'label' => 'Image URL', 'type' => 'text'],
                    ['key' => 'title', 'label' => 'Title', 'type' => 'text'],
                    ['key' => 'text', 'label' => 'Text', 'type' => 'textarea'],
                    ['key' => 'link_text', 'label' => 'Button Text', 'type' => 'text'],
                    ['key' => 'link', 'label' => 'Button URL', 'type' => 'text'],
                ],
            ],

            // Business Components
            'contact-form' => [
                'name' => 'Contact Form',
                'category' => 'business',
                'icon' => 'bi-envelope',
                'description' => 'Contact form with name, email, message',
                'defaults' => [
                    'email' => 'admin@example.com',
                    'submit_text' => 'Send Message',
                    'fields' => ['name', 'email', 'message'],
                ],
                'settings' => [
                    ['key' => 'email', 'label' => 'Send To Email', 'type' => 'text'],
                    ['key' => 'submit_text', 'label' => 'Button Text', 'type' => 'text'],
                ],
            ],
            'testimonials' => [
                'name' => 'Testimonials',
                'category' => 'business',
                'icon' => 'bi-chat-quote',
                'description' => 'Customer testimonials carousel',
                'defaults' => [
                    'items' => [
                        ['name' => 'John Doe', 'role' => 'CEO', 'text' => 'Great service!', 'avatar' => ''],
                        ['name' => 'Jane Smith', 'role' => 'Manager', 'text' => 'Excellent work!', 'avatar' => ''],
                    ],
                ],
                'settings' => [
                    ['key' => 'items', 'label' => 'Items (JSON)', 'type' => 'textarea'],
                ],
            ],
            'pricing' => [
                'name' => 'Pricing Table',
                'category' => 'business',
                'icon' => 'bi-currency-dollar',
                'description' => 'Pricing plans table',
                'defaults' => [
                    'plans' => [
                        ['name' => 'Basic', 'price' => '$9', 'features' => ['Feature 1', 'Feature 2'], 'cta' => 'Choose'],
                        ['name' => 'Pro', 'price' => '$29', 'features' => ['Feature 1', 'Feature 2', 'Feature 3'], 'cta' => 'Choose'],
                    ],
                ],
                'settings' => [
                    ['key' => 'plans', 'label' => 'Plans (JSON)', 'type' => 'textarea'],
                ],
            ],
            'faq' => [
                'name' => 'FAQ',
                'category' => 'business',
                'icon' => 'bi-question-circle',
                'description' => 'Frequently asked questions',
                'defaults' => [
                    'items' => [
                        ['question' => 'Question 1?', 'answer' => 'Answer 1'],
                        ['question' => 'Question 2?', 'answer' => 'Answer 2'],
                    ],
                ],
                'settings' => [
                    ['key' => 'items', 'label' => 'Items (JSON)', 'type' => 'textarea'],
                ],
            ],
            'team' => [
                'name' => 'Team Section',
                'category' => 'business',
                'icon' => 'bi-people',
                'description' => 'Team members grid',
                'defaults' => [
                    'members' => [
                        ['name' => 'Member 1', 'role' => 'Designer', 'bio' => 'Bio here'],
                        ['name' => 'Member 2', 'role' => 'Developer', 'bio' => 'Bio here'],
                    ],
                ],
                'settings' => [
                    ['key' => 'members', 'label' => 'Members (JSON)', 'type' => 'textarea'],
                ],
            ],
            'services' => [
                'name' => 'Services',
                'category' => 'business',
                'icon' => 'bi-grid-3x3',
                'description' => 'Services listing grid',
                'defaults' => [
                    'services' => [
                        ['title' => 'Service 1', 'description' => 'Description 1', 'icon' => 'bi-star'],
                        ['title' => 'Service 2', 'description' => 'Description 2', 'icon' => 'bi-heart'],
                    ],
                ],
                'settings' => [
                    ['key' => 'services', 'label' => 'Services (JSON)', 'type' => 'textarea'],
                ],
            ],

            // Advanced Components
            'custom-html' => [
                'name' => 'Custom HTML',
                'category' => 'advanced',
                'icon' => 'bi-code',
                'description' => 'Raw HTML code block',
                'defaults' => ['html' => '<div>Custom HTML</div>'],
                'settings' => [
                    ['key' => 'html', 'label' => 'HTML', 'type' => 'textarea'],
                ],
            ],
            'spacer' => [
                'name' => 'Spacer',
                'category' => 'advanced',
                'icon' => 'bi-arrows-vertical',
                'description' => 'Vertical spacing',
                'defaults' => ['height' => '40px'],
                'settings' => [
                    ['key' => 'height', 'label' => 'Height', 'type' => 'text'],
                ],
            ],
        ];

        self::$initialized = true;
    }

    public static function getAll(): array
    {
        self::init();
        return self::$components;
    }

    public static function getByCategory(string $category): array
    {
        self::init();
        return array_filter(self::$components, fn($c) => $c['category'] === $category);
    }

    public static function getCategories(): array
    {
        self::init();
        $categories = [];
        foreach (self::$components as $type => $comp) {
            $cat = $comp['category'];
            if (!isset($categories[$cat])) {
                $categories[$cat] = ['slug' => $cat, 'name' => ucfirst($cat), 'count' => 0];
            }
            $categories[$cat]['count']++;
        }
        return $categories;
    }

    public static function get(string $type): ?array
    {
        self::init();
        return self::$components[$type] ?? null;
    }

    public static function isContainer(string $type): bool
    {
        $comp = self::get($type);
        return $comp && !empty($comp['is_container']);
    }
}
