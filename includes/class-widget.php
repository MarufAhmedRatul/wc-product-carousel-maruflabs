<?php
if (!defined('ABSPATH')) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class WCPCML_Elementor_Widget extends Widget_Base {

    public function get_name() {
        return 'wcpcml-product-carousel';
    }

    public function get_title() {
        return esc_html__('WC Product Carousel', 'wc-product-carousel-maruflabs');
    }

    public function get_icon() {
        return 'eicon-products-slider';
    }

    public function get_categories() {
        return ['general'];
    }

    public function get_keywords() {
        return ['product', 'carousel', 'slider', 'woocommerce', 'maruflabs'];
    }

    public function get_style_depends() {
        return ['wcpcml-frontend'];
    }

    public function get_script_depends() {
        return ['wcpcml-frontend'];
    }

    protected function register_controls() {
        // --- CONTENT SECTION: SETTINGS ---
        $this->start_controls_section(
            'section_query',
            [
                'label' => esc_html__('Settings', 'wc-product-carousel-maruflabs'),
            ]
        );

        $this->add_control(
            'product_type',
            [
                'label'   => esc_html__('Product Type', 'wc-product-carousel-maruflabs'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'newest',
                'options' => [
                    'all'          => esc_html__('All Products', 'wc-product-carousel-maruflabs'),
                    'newest'       => esc_html__('Newest Products', 'wc-product-carousel-maruflabs'),
                    'on_sale'      => esc_html__('On Sale Products', 'wc-product-carousel-maruflabs'),
                    'best_selling' => esc_html__('Best Selling', 'wc-product-carousel-maruflabs'),
                    'top_rated'    => esc_html__('Top Rated', 'wc-product-carousel-maruflabs'),
                    'featured'     => esc_html__('Featured Product', 'wc-product-carousel-maruflabs'),
                ],
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__('Posts Per Page', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::NUMBER,
                'default' => 6,
            ]
        );

        $this->add_responsive_control(
            'column',
            [
                'label'          => esc_html__('Columns', 'wc-product-carousel-maruflabs'),
                'type'           => Controls_Manager::SELECT,
                'default'        => 5,
                'tablet_default' => 3,
                'mobile_default' => 2,
                'options'        => [1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5, 6 => 6],
            ]
        );

        $this->add_control(
            'advanced_heading',
            [
                'label' => esc_html__('Advanced', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'orderby',
            [
                'label' => esc_html__('Order By', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date' => esc_html__('Date', 'wc-product-carousel-maruflabs'),
                    'title' => esc_html__('Title', 'wc-product-carousel-maruflabs'),
                    'price' => esc_html__('Price', 'wc-product-carousel-maruflabs'),
                    'popularity' => esc_html__('Popularity', 'wc-product-carousel-maruflabs'),
                    'rand' => esc_html__('Random', 'wc-product-carousel-maruflabs'),
                ],
            ]
        );

        $this->add_control(
            'order',
            [
                'label' => esc_html__('Order', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'ASC' => esc_html__('ASC', 'wc-product-carousel-maruflabs'),
                    'DESC' => esc_html__('DESC', 'wc-product-carousel-maruflabs'),
                ],
            ]
        );

        $this->add_control(
            'categories',
            [
                'label' => esc_html__('Categories', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->get_product_categories(),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tags',
            [
                'label' => esc_html__('Tags', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->get_product_tags(),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'paginate',
            [
                'label' => esc_html__('Paginate', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none' => esc_html__('None', 'wc-product-carousel-maruflabs'),
                    'pagination' => esc_html__('Pagination', 'wc-product-carousel-maruflabs'),
                ],
            ]
        );

        $this->add_control(
            'show_sale_countdown',
            [
                'label' => esc_html__('Show Sale Countdown?', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'wc-product-carousel-maruflabs'),
                'label_off' => esc_html__('No', 'wc-product-carousel-maruflabs'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'product_layout',
            [
                'label' => esc_html__('Product Layout', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SELECT,
                'default' => 'grid',
                'options' => [
                    'grid' => esc_html__('Grid', 'wc-product-carousel-maruflabs'),
                    'list' => esc_html__('List', 'wc-product-carousel-maruflabs'),
                ],
            ]
        );

        $this->add_control(
            'list_layout',
            [
                'label'     => esc_html__('List Layout', 'wc-product-carousel-maruflabs'),
                'type'      => Controls_Manager::SELECT,
                'default'   => '1',
                'options'   => [
                    '1' => esc_html__('Style 1', 'wc-product-carousel-maruflabs'),
                    '2' => esc_html__('Style 2', 'wc-product-carousel-maruflabs'),
                    '3' => esc_html__('Style 3', 'wc-product-carousel-maruflabs'),
                    '4' => esc_html__('Style 4', 'wc-product-carousel-maruflabs'),
                    '5' => esc_html__('Style 5', 'wc-product-carousel-maruflabs'),
                    '6' => esc_html__('Style 6', 'wc-product-carousel-maruflabs'),
                ],
                'condition' => [
                    'product_layout' => 'list'
                ]
            ]
        );

        $this->add_responsive_control(
            'list_image_size',
            [
                'label' => esc_html__( 'Image Width', 'wc-product-carousel-maruflabs' ) . ' (%)',
                'type'       => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 30,
                    'unit' => '%',
                ],
                'size_units' => [ 'px', '%' ],
                'range' => [
                    '%' => [
                        'min' => 5,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .layout-list ul.products li.product .product-thumbnail' => 'width: {{SIZE}}{{UNIT}}; flex: 0 0 {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .layout-list ul.products li.product .product-details'   => 'width: calc(100% - {{SIZE}}{{UNIT}}); flex: 0 0 calc(100% - {{SIZE}}{{UNIT}});',
                ],
                'condition' => [
                    'product_layout' => 'list'
                ]
            ]
        );

        $this->add_control(
            'hide_category',
            [
                'label' => esc_html__('Hide Category', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => [
                    'product_layout' => 'list'
                ]
            ]
        );

        $this->add_control(
            'hide_rating',
            [
                'label' => esc_html__('Hide Rating', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => [
                    'product_layout' => 'list'
                ]
            ]
        );

        $this->add_control(
            'hide_button',
            [
                'label' => esc_html__('Hide Button', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => [
                    'product_layout' => 'list'
                ]
            ]
        );

        $this->end_controls_section();

        // --- CONTENT SECTION: ACTION BUTTONS ---
        $this->start_controls_section(
            'section_action_buttons',
            [
                'label' => esc_html__('Action Buttons & Toggles', 'wc-product-carousel-maruflabs'),
            ]
        );

        $this->add_control(
            'add_to_cart_template',
            [
                'label' => esc_html__('Add to Cart Template', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SELECT,
                'default' => 'icon',
                'options' => [
                    'icon' => esc_html__('Icon Only (Current)', 'wc-product-carousel-maruflabs'),
                    'normal' => esc_html__('Normal Button', 'wc-product-carousel-maruflabs'),
                ],
            ]
        );

        $this->add_control(
            'show_wishlist',
            [
                'label' => esc_html__('Show Wishlist', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'wc-product-carousel-maruflabs'),
                'label_off' => esc_html__('No', 'wc-product-carousel-maruflabs'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_compare',
            [
                'label' => esc_html__('Show Compare', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'wc-product-carousel-maruflabs'),
                'label_off' => esc_html__('No', 'wc-product-carousel-maruflabs'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_quick_view',
            [
                'label' => esc_html__('Show Quick View', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'wc-product-carousel-maruflabs'),
                'label_off' => esc_html__('No', 'wc-product-carousel-maruflabs'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_review_rating',
            [
                'label' => esc_html__('Show Review Rating', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'wc-product-carousel-maruflabs'),
                'label_off' => esc_html__('No', 'wc-product-carousel-maruflabs'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();


        // --- CONTENT SECTION: CAROUSEL OPTIONS ---
        $this->start_controls_section(
            'section_carousel',
            [
                'label' => esc_html__('Carousel Options', 'wc-product-carousel-maruflabs'),
            ]
        );

        $this->add_control(
            'enable_carousel',
            [
                'label' => esc_html__('Enable', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'wc-product-carousel-maruflabs'),
                'label_off' => esc_html__('No', 'wc-product-carousel-maruflabs'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'dimensions',
            [
                'label' => esc_html__('Dimensions', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                ],
                'condition' => [
                    'enable_carousel' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'slide_gap',
            [
                'label' => esc_html__('Slide Gap', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::NUMBER,
                'default' => 30,
                'condition' => [
                    'enable_carousel' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'navigation',
            [
                'label' => esc_html__('Navigation', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SELECT,
                'default' => 'arrows',
                'options' => [
                    'both'   => esc_html__('Arrows and Dots', 'wc-product-carousel-maruflabs'),
                    'arrows' => esc_html__('Arrows', 'wc-product-carousel-maruflabs'),
                    'dots'   => esc_html__('Dots', 'wc-product-carousel-maruflabs'),
                    'none'   => esc_html__('None', 'wc-product-carousel-maruflabs'),
                ],
                'condition' => [
                    'enable_carousel' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'pause_on_hover',
            [
                'label' => esc_html__('Pause on Hover', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'wc-product-carousel-maruflabs'),
                'label_off' => esc_html__('No', 'wc-product-carousel-maruflabs'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'enable_carousel' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => esc_html__('Autoplay', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'wc-product-carousel-maruflabs'),
                'label_off' => esc_html__('No', 'wc-product-carousel-maruflabs'),
                'return_value' => 'yes',
                'default' => 'no',
                'condition' => [
                    'enable_carousel' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'loop',
            [
                'label' => esc_html__('Infinite Loop', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'wc-product-carousel-maruflabs'),
                'label_off' => esc_html__('No', 'wc-product-carousel-maruflabs'),
                'return_value' => 'yes',
                'default' => 'no',
                'condition' => [
                    'enable_carousel' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        // --- CONTENT SECTION: CAROUSEL ARROWS ---
        $this->start_controls_section(
            'section_arrows',
            [
                'label' => esc_html__('Carousel Arrows', 'wc-product-carousel-maruflabs'),
                'condition' => [
                    'enable_carousel' => 'yes',
                    'navigation' => ['arrows', 'both'],
                ],
            ]
        );

        $this->add_control(
            'display_on_hover',
            [
                'label' => esc_html__('Disaply on Hover', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'wc-product-carousel-maruflabs'),
                'label_off' => esc_html__('No', 'wc-product-carousel-maruflabs'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'next_button_heading',
            [
                'label' => esc_html__('Next button', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'next_vertical',
            [
                'label' => esc_html__('Next Vertical', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'top' => [
                        'title' => esc_html__('Top', 'wc-product-carousel-maruflabs'),
                        'icon' => 'eicon-v-align-top',
                    ],
                    'bottom' => [
                        'title' => esc_html__('Bottom', 'wc-product-carousel-maruflabs'),
                        'icon' => 'eicon-v-align-bottom',
                    ],
                ],
                'default' => 'top',
            ]
        );

        $this->add_responsive_control(
            'next_vertical_value',
            [
                'label' => esc_html__('Next Vertical Value', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => ['min' => -100, 'max' => 100],
                    '%' => ['min' => 0, 'max' => 100],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 35,
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next' => 'top: auto; bottom: auto; {{next_vertical.value}}: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'next_horizontal',
            [
                'label' => esc_html__('Next Horizontal', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'wc-product-carousel-maruflabs'),
                        'icon' => 'eicon-h-align-left',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'wc-product-carousel-maruflabs'),
                        'icon' => 'eicon-h-align-right',
                    ],
                ],
                'default' => 'right',
            ]
        );

        $this->add_responsive_control(
            'next_horizontal_value',
            [
                'label' => esc_html__('Next Horizontal Value', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => ['min' => -100, 'max' => 100],
                    '%' => ['min' => 0, 'max' => 100],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => -15,
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next' => 'left: auto; right: auto; {{next_horizontal.value}}: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'prev_button_heading',
            [
                'label' => esc_html__('Prev button', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'prev_vertical',
            [
                'label' => esc_html__('Prev Vertical', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'top' => [
                        'title' => esc_html__('Top', 'wc-product-carousel-maruflabs'),
                        'icon' => 'eicon-v-align-top',
                    ],
                    'bottom' => [
                        'title' => esc_html__('Bottom', 'wc-product-carousel-maruflabs'),
                        'icon' => 'eicon-v-align-bottom',
                    ],
                ],
                'default' => 'top',
            ]
        );

        $this->add_responsive_control(
            'prev_vertical_value',
            [
                'label' => esc_html__('Prev Vertical Value', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => ['min' => -100, 'max' => 100],
                    '%' => ['min' => 0, 'max' => 100],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 35,
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-prev' => 'top: auto; bottom: auto; {{prev_vertical.value}}: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'prev_horizontal',
            [
                'label' => esc_html__('Prev Horizontal', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'wc-product-carousel-maruflabs'),
                        'icon' => 'eicon-h-align-left',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'wc-product-carousel-maruflabs'),
                        'icon' => 'eicon-h-align-right',
                    ],
                ],
                'default' => 'left',
            ]
        );

        $this->add_responsive_control(
            'prev_horizontal_value',
            [
                'label' => esc_html__('Prev Horizontal Value', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => ['min' => -100, 'max' => 100],
                    '%' => ['min' => 0, 'max' => 100],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => -15,
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-prev' => 'left: auto; right: auto; {{prev_horizontal.value}}: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // --- STYLE SECTION: LIST ---
        $this->start_controls_section(
            'section_style_list',
            [
                'label' => esc_html__('List', 'wc-product-carousel-maruflabs'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'list_bg_color',
            [
                'label' => esc_html__('Background Color', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wcpcml-carousel-wrapper' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'list_padding',
            [
                'label' => esc_html__('Padding', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .wcpcml-carousel-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'list_alignment',
            [
                'label' => esc_html__('Alignment', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'wc-product-carousel-maruflabs'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'wc-product-carousel-maruflabs'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'wc-product-carousel-maruflabs'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .wcpcml-carousel-wrapper' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'list_border',
                'selector' => '{{WRAPPER}} .wcpcml-carousel-wrapper',
            ]
        );

        $this->add_responsive_control(
            'list_border_radius',
            [
                'label' => esc_html__('Border Radius', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .wcpcml-carousel-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'list_box_shadow',
                'selector' => '{{WRAPPER}} .wcpcml-carousel-wrapper',
            ]
        );

        $this->end_controls_section();

        // --- STYLE SECTION: TITLE ---
        $this->start_controls_section(
            'section_style_title',
            [
                'label' => esc_html__('Title', 'wc-product-carousel-maruflabs'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .woocommerce-loop-product__title',
            ]
        );

        $this->start_controls_tabs('title_style_tabs');

        $this->start_controls_tab('title_style_normal', ['label' => esc_html__('Normal', 'wc-product-carousel-maruflabs')]);
        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .woocommerce-loop-product__title' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_tab();

        $this->start_controls_tab('title_style_hover', ['label' => esc_html__('Hover', 'wc-product-carousel-maruflabs')]);
        $this->add_control(
            'title_hover_color',
            [
                'label' => esc_html__('Hover Color', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product:hover .woocommerce-loop-product__title' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__('Margin', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .woocommerce-loop-product__title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // --- STYLE SECTION: PRICE ---
        $this->start_controls_section(
            'section_style_price',
            [
                'label' => esc_html__('Price', 'wc-product-carousel-maruflabs'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'price_typography',
                'selector' => '{{WRAPPER}} .price',
            ]
        );

        $this->add_control(
            'price_color',
            [
                'label' => esc_html__('Color', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .price' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // --- STYLE SECTION: CAROUSEL ARROWS ---
        $this->start_controls_section(
            'section_style_arrows',
            [
                'label' => esc_html__('Carousel Arrows', 'wc-product-carousel-maruflabs'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'enable_carousel' => 'yes',
                    'navigation' => ['arrows', 'both'],
                ],
            ]
        );

        $this->start_controls_tabs('arrows_style_tabs');

        $this->start_controls_tab('arrows_style_normal', ['label' => esc_html__('Normal', 'wc-product-carousel-maruflabs')]);
        $this->add_control(
            'arrows_color',
            [
                'label' => esc_html__('Color', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'arrows_bg',
                'selector' => '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev',
            ]
        );
        $this->end_controls_tab();

        $this->start_controls_tab('arrows_style_hover', ['label' => esc_html__('Hover', 'wc-product-carousel-maruflabs')]);
        $this->add_control(
            'arrows_hover_color',
            [
                'label' => esc_html__('Hover Color', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next:hover, {{WRAPPER}} .swiper-button-prev:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'arrows_bg_hover',
                'selector' => '{{WRAPPER}} .swiper-button-next:hover, {{WRAPPER}} .swiper-button-prev:hover',
            ]
        );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'arrows_border',
                'selector' => '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'arrows_border_radius',
            [
                'label' => esc_html__('Border Radius', 'wc-product-carousel-maruflabs'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'arrows_box_shadow',
                'selector' => '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev',
            ]
        );

        $this->end_controls_section();

    }

    private function get_product_categories() {
        $categories = get_terms([
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
        ]);
        $options = [];
        if (!is_wp_error($categories) && !empty($categories)) {
            foreach ($categories as $category) {
                $options[$category->term_id] = $category->name;
            }
        }
        return $options;
    }

    private function get_product_tags() {
        $tags = get_terms([
            'taxonomy' => 'product_tag',
            'hide_empty' => true,
        ]);
        $options = [];
        if (!is_wp_error($tags) && !empty($tags)) {
            foreach ($tags as $tag) {
                $options[$tag->term_id] = $tag->name;
            }
        }
        return $options;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $query_args = [
            'post_type'      => 'product',
            'posts_per_page' => $settings['posts_per_page'] ?: 6,
            'orderby'        => $settings['orderby'] ?: 'date',
            'order'          => $settings['order'] ?: 'DESC',
        ];

        // Handle Product Type
        switch ($settings['product_type']) {
            case 'on_sale':
                $query_args['post__in'] = array_merge([0], wc_get_product_ids_on_sale());
                break;
            case 'best_selling':
                $query_args['meta_key'] = 'total_sales';
                $query_args['orderby'] = 'meta_value_num';
                break;
            case 'top_rated':
                $query_args['meta_key'] = '_wc_average_rating';
                $query_args['orderby'] = 'meta_value_num';
                break;
            case 'featured':
                $query_args['tax_query'][] = [
                    'taxonomy' => 'product_visibility',
                    'field'    => 'name',
                    'terms'    => 'featured',
                    'operator' => 'IN',
                ];
                break;
        }

        if (!empty($settings['categories'])) {
            $query_args['tax_query'][] = [
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $settings['categories'],
            ];
        }

        if (!empty($settings['tags'])) {
            $query_args['tax_query'][] = [
                'taxonomy' => 'product_tag',
                'field'    => 'term_id',
                'terms'    => $settings['tags'],
            ];
        }

        $query = new \WP_Query($query_args);

        if (!$query->have_posts()) {
            if (\Elementor\Plugin::instance()->editor->is_edit_mode()) {
                echo '<div style="padding: 20px; border: 1px dashed #ccc; text-align: center;">';
                echo esc_html__('No products found for the selected criteria.', 'wc-product-carousel-maruflabs');
                echo '</div>';
            }
            return;
        }

        // Prepare config for JS
        $carousel_config = [
            'slidesPerView'        => (int) ($settings['column'] ?? 5),
            'slidesPerView_tablet' => (int) ($settings['column_tablet'] ?? ($settings['column'] ?? 3)),
            'slidesPerView_mobile' => (int) ($settings['column_mobile'] ?? 2),
            'loop'                 => ($settings['loop'] ?? 'no') === 'yes',
            'autoplay'             => ($settings['autoplay'] ?? 'no') === 'yes',
            'pause_on_hover'       => ($settings['pause_on_hover'] ?? 'no') === 'yes',
            'navigation'           => in_array(($settings['navigation'] ?? 'arrows'), ['arrows', 'both']),
            'pagination'           => in_array(($settings['navigation'] ?? 'arrows'), ['dots', 'both']),
            'slide_gap'            => (int) ($settings['slide_gap'] ?? 30),
            'slide_gap_tablet'     => (int) ($settings['slide_gap_tablet'] ?? ($settings['slide_gap'] ?? 20)),
            'slide_gap_mobile'     => (int) ($settings['slide_gap_mobile'] ?? 15),
            'dimensions'           => (int) ($settings['dimensions'] ?? 1),
        ];

        $wrapper_classes = ['wcpcml-carousel-wrapper', 'swiper-container'];
        if (($settings['display_on_hover'] ?? 'yes') === 'yes') {
            $wrapper_classes[] = 'arrows-on-hover';
        }

        // Apply toggles
        if (($settings['show_wishlist'] ?? 'yes') !== 'yes') {
            $wrapper_classes[] = 'hide-wishlist';
        }
        if (($settings['show_compare'] ?? 'yes') !== 'yes') {
            $wrapper_classes[] = 'hide-compare';
        }
        if (($settings['show_quick_view'] ?? 'yes') !== 'yes') {
            $wrapper_classes[] = 'hide-quick-view';
        }
        if (($settings['show_review_rating'] ?? 'yes') !== 'yes') {
            $wrapper_classes[] = 'hide-rating';
        }

        if (($settings['product_layout'] ?? 'grid') === 'list') {
            $wrapper_classes[] = 'layout-list';
            $wrapper_classes[] = 'products-list-' . ($settings['list_layout'] ?? '1');
            if (($settings['hide_category'] ?? 'no') === 'yes') $wrapper_classes[] = 'hide-category';
            if (($settings['hide_rating'] ?? 'no') === 'yes') $wrapper_classes[] = 'hide-rating'; // Keep existing list option support
            if (($settings['hide_button'] ?? 'no') === 'yes') $wrapper_classes[] = 'hide-button';
        }

        add_filter('post_class', [$this, 'add_swiper_class']);
        
        // Add wrappers for design consistency
        add_action('woocommerce_before_shop_loop_item_title', [$this, 'product_details_wrapper_start'], 20);
        add_action('woocommerce_after_shop_loop_item', [$this, 'product_details_wrapper_end'], 30);
        add_action('woocommerce_after_shop_loop_item', [$this, 'product_action_wrapper_start'], 7);
        add_action('woocommerce_after_shop_loop_item', [$this, 'product_action_wrapper_end'], 15);

        // Force rating display even if 0
        remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);
        add_action('woocommerce_after_shop_loop_item_title', [$this, 'custom_product_rating'], 5);

        $btn_template = $settings['add_to_cart_template'] ?? 'icon';
        if ($btn_template === 'normal') {
            // Move Add to Cart outside the product_actions wrapper
            remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
            add_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 20);
        }

        ?>
        <div class="<?php echo esc_attr(implode(' ', $wrapper_classes)); ?>" data-config='<?php echo esc_attr(json_encode($carousel_config)); ?>'>
            <ul class="swiper-wrapper products">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <?php wc_get_template_part('content', 'product'); ?>
                <?php endwhile; ?>
            </ul>

            <?php if ($carousel_config['navigation']) : ?>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            <?php endif; ?>

            <?php if ($carousel_config['pagination']) : ?>
                <div class="swiper-pagination"></div>
            <?php endif; ?>
        </div>
        <?php

        // Cleanup actions
        remove_action('woocommerce_before_shop_loop_item_title', [$this, 'product_details_wrapper_start'], 20);
        remove_action('woocommerce_after_shop_loop_item', [$this, 'product_details_wrapper_end'], 30);
        remove_action('woocommerce_after_shop_loop_item', [$this, 'product_action_wrapper_start'], 7);
        remove_action('woocommerce_after_shop_loop_item', [$this, 'product_action_wrapper_end'], 15);

        remove_action('woocommerce_after_shop_loop_item_title', [$this, 'custom_product_rating'], 5);
        add_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);

        if ($btn_template === 'normal') {
            remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 20);
            add_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
        }

        remove_filter('post_class', [$this, 'add_swiper_class']);
        wp_reset_postdata();
    }

    public function product_details_wrapper_start() {
        echo '<div class="product-details">';
    }

    public function product_details_wrapper_end() {
        echo '</div>';
    }

    public function product_action_wrapper_start() {
        echo '<div class="product-actions">';
    }

    public function product_action_wrapper_end() {
        echo '</div>';
    }

    public function custom_product_rating() {
        global $product;
        if ( ! wc_review_ratings_enabled() ) {
            return;
        }
        $average = $product->get_average_rating();
        echo '<div class="star-rating" role="img" aria-label="' . esc_attr( sprintf( __( 'Rated %s out of 5', 'woocommerce' ), $average ) ) . '">';
        echo wc_get_star_rating_html( $average, 0 );
        echo '</div>';
    }

    public function add_swiper_class($classes) {
        $classes[] = 'swiper-slide';
        return $classes;
    }
}
