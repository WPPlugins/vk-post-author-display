<?php
/*
Plugin Name: VK Post Author Display
Plugin URI: http://demo.bizvektor.com/vkpostauthordisplay/
Description: Show post author information at post bottom.
Version: 0.1.1.2
Author: Vektor,Inc.
Author URI: http://vektor-inc.co.jp
License: GPL2

/*  Copyright 2013 Hidekazu Ishikawa ( email : kurudrive@gmail.com )

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License, version 2, as
	published by the Free Software Foundation.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/
/*-------------------------------------------*/

add_filter( 'the_content', 'add_author');
function add_author($content){
	if ( is_single()){
		if ( get_post_type() == 'post'){
			$author_unit = 
				'<div id="padSection">'.
				'<h4>Author Profile</h4>'.
				'<div id="avatar">'.get_avatar( get_the_author_meta('email'), 80 ).'</div>'.
				'<dl id="profileTxtSet"><dt>'.get_the_author_meta( display_name, $author ).'</dt>'.'<dd>'.nl2br(get_the_author_meta( description, $author )).'</dd></dl>'.
				'</div>';
			$content = $content.$author_unit;
		}
	}
	return $content;
}
function set_post_autor_css(){
	if ( get_post_type() == 'post'){
		wp_enqueue_style( 'set_vk_post_autor_css', plugins_url() . '/vk-post-author-display/css/vk-post-author.css' , false, '2013-02-05');
	}
}
add_action('wp_head', 'set_post_autor_css');