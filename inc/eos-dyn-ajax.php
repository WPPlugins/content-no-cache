<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_ajax_eos_dyn_get_content','eos_dyn_get_content' );
add_action( 'wp_ajax_nopriv_eos_dyn_get_content','eos_dyn_get_content' );
//Ajax function to retrieve the dynamic content
function eos_dyn_get_content(){
  if( !isset( $_POST['id'] ) || 0 === absint( $_POST['id'] ) ){
    die();
    exit;
  }
  $post = get_post( absint( $_POST['id'] ) );
  if( $post ){
    if( class_exists( 'WPBMap' ) ) WPBMap::addAllMappedShortcodes(); //If VisualComposer is active
    if( class_exists( 'EOSBMap' ) ) EOSBMap::addAllMappedShortcodes(); //If Freesoul Builder is active
    echo do_shortcode( apply_filters( 'the_content',$post->post_content ) );
  }
  die();
  exit;
}
