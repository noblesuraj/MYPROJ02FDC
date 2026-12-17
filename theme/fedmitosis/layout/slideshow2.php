<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Slideshow layout
 * @package   theme_fedmitosis
 * @author Amit Singh <web.amitsingh@gmail.com>
 * For full information about creating Moodle themes, see:
 * http://docs.moodle.org/dev/Themes_2.0
 */
defined('MOODLE_INTERNAL') || die();

$numberofadminslides = theme_fedmitosis_get_setting('numberofadminslides');

$slidecontent2 = '';
if ($numberofadminslides) {
    $slidecontent2 = '<div class="adminslide slide-box"><div id="student-carousel" class="carousel slide" data-ride="carousel">';
        
    $slidecontent2 .= '<ol class="carousel-indicators">';
            for ($s = 0; $s < $numberofadminslides; $s++) : $clstxt = ($s == "0") ? ' class="active"' : '';
                $slidecontent2 .= '<li data-target="#student-carousel" data-slide-to="'.$s.'" '.$clstxt.'></li>';
            endfor;
        $slidecontent2 .= '</ol>';
        
        $slidecontent2 .= '<div class="carousel-inner" role="listbox">';
            for ($s1 = 1; $s1 <= $numberofadminslides; $s1++) :
                if (!theme_fedmitosis_has_slideimage('adminslide' . $s1 . 'image')) {
                    continue;
                }
                $clstxt2 = ($s1 == 1) ? ' active' : '';
                $slidecaption = theme_fedmitosis_get_setting('adminslide' . $s1 . 'caption', true);
                $slidedesc = theme_fedmitosis_get_setting('adminslide' . $s1 . 'desc', 'format_html');
                $slideimg = theme_fedmitosis_render_adminslide($s1, 'adminslide' . $s1 . 'image');
                $slidecontent2 .= '<div class="carousel-item '.$clstxt2.'" style="background-image: url('.$slideimg.')">';
//                    $slidecontent2 .= '<img src="'.$slideimg.'" alt="slide" class="slidepix">';
                    $slidecontent2 .= '<div class=" carousel-overlay-content container-fluid">
                        <div class="content-wrap">';
                            if (!empty($slidecaption)) { 
                                $slidecontent2 .= '<h2 class="slide-title">'.$slidecaption.'</h2><br>';
                            }
                            if (!empty($slidedesc)) {
                                $slidecontent2 .= '<p class="slide-desc">'.$slidedesc.'</p>';
                            }
                    $slidecontent2 .= '</div></div></div>';
               endfor;
            $slidecontent2 .= '</div>';
            $slidecontent2 .= '<a class="left carousel-control carousel-control-prev" href="#student-carousel" data-slide="prev"></a>';
            $slidecontent2 .= '<a class="right carousel-control carousel-control-next" href="#student-carousel" data-slide="next"></a>';
        $slidecontent2 .= '</div></div>';

    $slidecontent2 .= '<style>
        .carousel-item-next.carousel-item-left, .carousel-item-prev.carousel-item-right {
            -webkit-transform: translateX(0); transform: translateX(0);
        }
        @supports ((-webkit-transform-style: preserve-3d) or (transform-style: preserve-3d)) {
            .carousel-item-next.carousel-item-left, .carousel-item-prev.carousel-item-right {
                -webkit-transform: translate3d(0, 0, 0); transform: translate3d(0, 0, 0);
            }
        }
        .carousel-item-next, .active.carousel-item-right {
            -webkit-transform: translateX(100%); transform: translateX(100%);
        }
        @supports ((-webkit-transform-style: preserve-3d) or (transform-style: preserve-3d)) {
            .carousel-item-next, .active.carousel-item-right {
                -webkit-transform: translate3d(100%, 0, 0); transform: translate3d(100%, 0, 0);
            }
        }
        .carousel-item-prev, .active.carousel-item-left {
            -webkit-transform: translateX(-100%); transform: translateX(-100%);
        }
        @supports ((-webkit-transform-style: preserve-3d) or (transform-style: preserve-3d)) {
            .carousel-item-prev, .active.carousel-item-left {
                -webkit-transform: translate3d(-100%, 0, 0); transform: translate3d(-100%, 0, 0);
            }
        }
        .carousel-fade .carousel-item {
            opacity: 0; transition-duration: .6s; transition-property: opacity;
        }
        @supports ((-webkit-transform-style: preserve-3d) or (transform-style: preserve-3d)) {
            .carousel-fade .carousel-item-next, .carousel-fade .carousel-item-prev, .carousel-fade .carousel-item.active,
            .carousel-fade .active.carousel-item-left, .carousel-fade .active.carousel-item-prev {
                -webkit-transform: translate3d(0, 0, 0); transform: translate3d(0, 0, 0);
            }
        }
    </style>';
}
