<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Widget_Base;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Demo_Elementor_Video_PopUp extends Widget_Base {

    public function get_name() {
        return 'demo-video-popup';
    }
    
    public function get_title() {
        return __( 'Video PopUp', 'demo-core' );
    }

    public function get_icon() {
        return 'demo-icon eicon-play';
    }

    public function get_categories() {
        return [ 'demo_elementor_widgets' ];
    }
    public function get_keywords() {
        return [ 'video', 'video popup', 'popup video', 'video play', 'play button','youtube', 'vimeo' ];
    }

    public function get_script_depends() {
        return [
             'jquery-youtubepopup',
        ];
    }
    
    public function get_help_url() {
        return 'https://thepixelcurve.com/docs/general-widgets/call-to-action-widget/';
    }
    
    protected function register_controls() {

      
        $this->start_controls_section(

            'section_video',
            [
                'label' => __('Video', 'demo-core'),
            ]
        );

        $this->add_control(
            'video_style',
            [
                'label'   => __('Style', 'demo-core'),
                'type'    => Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1'                         => __('Style 1', 'demo-core'),
                    '2'                         => __('Style 2', 'demo-core'),
                    '3'                         => __('Style 3', 'demo-core'),
                    '4'                         => __('Style 4', 'demo-core'),
                    '5'                         => __('Style 5', 'demo-core'),
                    'demo-video-popup-left'  => __('Style 6', 'demo-core'),
                    'demo-video-popup'       => __('Style 7', 'demo-core'),
                    'demo-video-popup-round' => __('Style 8', 'demo-core'),
                ],
            ]
        );
        $this->add_control(
            'popup_text',
            [
                'label'       => __('Video PopUp Text', 'demo-core'),
                'type'        => Controls_Manager::TEXT,
                'default'     => __('Play Video', 'demo-core'),
                'placeholder' => __('Play Video', 'demo-core'),
                'condition' => [
                    'video_style' => '2',
                ],
            ]
        );
        $this->add_control(
            'video_type',
            [
                'label'   => __('Video Source', 'demo-core'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'youtube',
                'options' => [
                    'youtube' => __('YouTube', 'demo-core'),
                    'vimeo'   => __('Vimeo', 'demo-core'),
                ],
            ]
        );

        $this->add_control(
            'video_link',
            [
                'label'       => __('Link', 'demo-core'),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => __('Enter your YouTube link', 'demo-core'),
                'default'     => 'https://www.youtube.com/watch?v=MLpWrANjFbI&ab_channel=eidelchteinadvogados',
                'label_block' => true,
                'condition'   => [
                    'video_type' => 'youtube',
                ],
            ]
        );

        $this->add_control(
            'vimeo_link',
            [
                'label'       => __('Link', 'demo-core'),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => __('Enter your Vimeo link', 'demo-core'),
                'default'     => 'https://vimeo.com/235215203',
                'label_block' => true,
                'condition'   => [
                    'video_type' => 'vimeo',
                ],
            ]
        );

        $this->add_control(
            'image_overlay',
            [
                'label'   => __('Image', 'demo-core'),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'video_style' => array('demo-video-popup-left', 'demo-video-popup-right', 'demo-video-popup-round'),
                ],
            ]
        );

        $this->add_control(
            'heading_youtube',
            [
                'label'     => __('Video Options', 'demo-core'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );


        // YouTube.
        $this->add_control(
            'yt_autoplay',
            [
                'label' => __('Autoplay', 'demo-core'),
                'type'  => Controls_Manager::SWITCHER,
            ]
        );
        $this->add_responsive_control(
            'align',
            [
                'label' => __( 'Alignment', 'demo-core' ),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __( 'Left', 'demo-core' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __( 'Center', 'demo-core' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __( 'Right', 'demo-core' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-video-popup-wrapper' => 'text-align: {{VALUE}};',
                ],
                'default' => 'center',
                'separator' =>'before',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_video_style',
            [
                'label' => __('Video', 'demo-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label'     => __('Icon Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-video-popup-wrapper .video i'                  => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-wrapper a.play-icon-text'                  => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-wrapper .play-btn::after'                  => 'border-left-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-wrapper .play-btn:before'                  => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-wrapper .play-btn'                  => 'Background: radial-gradient(rgba(255, 188, 0, 0.94) 60%, {{VALUE}} 62%);',
                    '{{WRAPPER}} .demo-video-popup-wrapper .video-play-button span'                  => 'border-left-color: {{VALUE}};',
                ],
                'condition' => [
                    'video_style' => array('1', '2', '3', '4', '5'),
                ],
            ]
        );
        $this->add_control(
            'video_border_color',
            [
                'label'     => __('Background', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-video-popup::before'                  => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup a.icon-video'             => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup a.icon-video:hover'       => 'background: {{VALUE}};',

                    '{{WRAPPER}} .demo-video-popup-round'                    => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-round a.icon-video'       => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-round a.icon-video:hover' => 'background: {{VALUE}};',

                    '{{WRAPPER}} .demo-video-popup-left::before'             => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-left a.icon-video'        => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-left a.icon-video:hover'  => 'background: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-wrapper .video i'  => 'background: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-wrapper .play-btn'  => 'background: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-wrapper .video-play-button:after'  => 'background: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-wrapper .video-play-button:before'  => 'background: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-wrapper .play-btn:before'                  => 'background: {{VALUE}};',
                ],
                'condition' => [
                    'video_style' => array('1', '3', '4', 'demo-video-popup-left', 'demo-video-popup-right', 'demo-video-popup-round'),
                ],
            ]
        );

        $this->add_control(
            'video_overlay_color',
            [
                'label'     => __('Overlay Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-video-popup:hover:after'       => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-round:hover:after' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-video-popup-left:hover:after'  => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'video_style' => array('demo-video-popup-left', 'demo-video-popup-right', 'demo-video-popup-round'),
                ],
            ]
        );
        $this->add_control(
            'play_bg_size',
            [
                'label'     => __('Play Background Size', 'demo-core'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 250,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-video-popup a.icon-video'       => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .demo-video-popup-round a.icon-video' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .demo-video-popup-left a.icon-video'  => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .demo-video-popup-wrapper .video i'  => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'video_style' => array('1', 'demo-video-popup-left', 'demo-video-popup-right', 'demo-video-popup-round'),
                ],
            ]
        );

        $this->add_control(
            'play_icon_size',
            [
                'label'     => __('Play Icon Size', 'demo-core'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 80,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-video-popup i.icofont-ui-play'       => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .demo-video-popup-round i.icofont-ui-play' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .demo-video-popup-left i.icofont-ui-play'  => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .demo-video-popup-wrapper .video i'  => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .demo-video-popup-left a.icon-video'  => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'video_style' => array('1', 'demo-video-popup-left', 'demo-video-popup-right', 'demo-video-popup-round'),
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'Content_typography',
                'selector' => '{{WRAPPER}} .demo-video-popup-wrapper a.play-icon-text',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_TEXT,
                ],
                'condition' => [
                    'video_style' => array('2'),
                ],
            ]
        );
        $this->end_controls_section();

    } // End options

    protected function render( $instance = [] ) {
    
       $settings = $this->get_settings_for_display();
        $id       = $this->get_id();
        ?>

        <div class="demo-video-popup-wrapper">

        <?php if ($settings['video_style'] == '1'): ?>

            <div class="video">
                <a class="<?php echo $id; ?>bla-<?php if ($settings['yt_autoplay'] == 'yes'): echo '1'; else: echo '2'; endif;?>" href="<?php if ($settings['video_type'] == 'youtube'): ?><?php echo $settings['video_link']; ?><?php else: echo $settings['vimeo_link']; endif;?>"><i class="flaticon-play"></i></a>
            </div>

        <?php elseif ($settings['video_style'] == '2'): ?>

          <a href="<?php if ($settings['video_type'] == 'youtube'): ?><?php echo $settings['video_link']; ?><?php else: echo $settings['vimeo_link']; endif;?>" class="icon-video play-icon-text <?php echo $id; ?>bla-<?php if ($settings['yt_autoplay'] == 'yes'): echo '1'; else: echo '2'; endif;?>"><i class="flaticon-play-button" aria-hidden="true">&nbsp;</i> <?php echo $settings['popup_text']; ?></a>

        <?php elseif ($settings['video_style'] == '3'): ?>

          <a style="<?php if ($settings['align'] == 'left'): echo 'float:left'; elseif($settings['align'] == 'right') : echo 'float:right'; elseif($settings['align'] == 'center'): echo 'float:none'; endif; ?>" class="play-btn <?php echo $id; ?>bla-<?php if ($settings['yt_autoplay'] == 'yes'): echo '1'; else: echo '2'; endif;?>" href="<?php if ($settings['video_type'] == 'youtube'): ?><?php echo $settings['video_link']; ?><?php else: echo $settings['vimeo_link']; endif;?>"></a>

        <?php elseif ($settings['video_style'] == '4'): ?>
            <div class="video-popup-4" style="<?php if ($settings['align'] == 'left'): echo 'float:left'; elseif($settings['align'] == 'right') : echo 'float:right'; elseif($settings['align'] == 'center'): echo 'float:none'; endif; ?>">
            <a id="play-video" class="video-play-button <?php echo $id; ?>bla-<?php if ($settings['yt_autoplay'] == 'yes'): echo '1'; else: echo '2'; endif;?>" href="<?php if ($settings['video_type'] == 'youtube'): ?><?php echo $settings['video_link']; ?><?php else: echo $settings['vimeo_link']; endif;?>">
              <span></span>
            </a>
        </div>s
        <?php elseif ($settings['video_style'] == '5'): ?>
            <div class="video-popup-5" style="<?php if ($settings['align'] == 'left'): echo 'float:left'; elseif($settings['align'] == 'right') : echo 'float:right'; elseif($settings['align'] == 'center'): echo 'float:none'; endif; ?>">
            <a class="<?php echo $id; ?>bla-<?php if ($settings['yt_autoplay'] == 'yes'): echo '1'; else: echo '2'; endif;?>" href="<?php if ($settings['video_type'] == 'youtube'): ?><?php echo $settings['video_link']; ?><?php else: echo $settings['vimeo_link']; endif;?>">
                <svg version="1.1" id="play" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" height="100px" width="100px"
                     viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve">
                  <path class="stroke-solid" fill="none" stroke="<?php if($settings['icon_color']) : echo $settings['icon_color']; else : echo 'white'; endif; ?>"  d="M49.9,2.5C23.6,2.8,2.1,24.4,2.5,50.4C2.9,76.5,24.7,98,50.3,97.5c26.4-0.6,47.4-21.8,47.2-47.7
                    C97.3,23.7,75.7,2.3,49.9,2.5"/>
                  <path class="stroke-dotted" fill="none" stroke="<?php if($settings['icon_color']) : echo $settings['icon_color']; else : echo 'white'; endif; ?>"  d="M49.9,2.5C23.6,2.8,2.1,24.4,2.5,50.4C2.9,76.5,24.7,98,50.3,97.5c26.4-0.6,47.4-21.8,47.2-47.7
                    C97.3,23.7,75.7,2.3,49.9,2.5"/>
                  <path class="icon" fill="<?php if($settings['icon_color']) : echo $settings['icon_color']; else : echo 'white'; endif; ?>" d="M38,69c-1,0.5-1.8,0-1.8-1.1V32.1c0-1.1,0.8-1.6,1.8-1.1l34,18c1,0.5,1,1.4,0,1.9L38,69z"/>
                </svg>
            </a>
        </div>
        <?php elseif ($settings['video_style'] == 'demo-video-popup' || $settings['video_style'] == 'demo-video-popup-left' || $settings['video_style'] == 'demo-video-popup-round' && $settings['video_type'] == 'youtube'): ?>

               <div class="<?php echo $settings['video_style'] ?>">
                  <img src="<?php echo $settings['image_overlay']['url']; ?>" alt="Video Overlay Image">
                  <a href="<?php echo $settings['video_link']; ?>" class="icon-video <?php echo $id; ?>bla-<?php if ($settings['yt_autoplay'] == 'yes'): echo '1'; else: echo '2'; endif;?>"><span><i class="flaticon-play"></i></span></a>
               </div>

       <?php elseif ($settings['video_style'] == 'demo-video-popup' || $settings['video_style'] == 'demo-video-popup-left' || $settings['video_style'] == 'demo-video-popup-round' && $settings['video_type'] == 'vimeo'): ?>

               <div class="<?php echo $settings['video_style'] ?>">
                  <img src="<?php echo $settings['image_overlay']['url']; ?>" alt="Video Overlay Image">
                  <a href="<?php echo $settings['vimeo_link']; ?>" class="icon-video <?php echo $id; ?>bla-<?php if ($settings['yt_autoplay'] == 'yes'): echo '1'; else: echo '2'; endif;?>"><span><i class="flaticon-play"></i></span></a>
               </div>

        <?php endif;?>

        </div>
    <script>
        jQuery(document).ready(function () {
            jQuery(function(){
              jQuery("a.<?php echo $id; ?>bla-1").YouTubePopUp();
              jQuery("a.<?php echo $id; ?>bla-2").YouTubePopUp( { autoplay: 0 } ); // Disable autoplay
            });
        });
    </script>
    <?php 
    }

}