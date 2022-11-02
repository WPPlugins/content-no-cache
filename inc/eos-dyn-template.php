<?php
defined( 'ABSPATH' ) || exit;
global $post;
echo do_shortcode( apply_filters( 'the_content',$post->post_content ) );
