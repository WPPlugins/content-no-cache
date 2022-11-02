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
  if( isset( $_POST['request'] ) && 'remote' === $_POST['request'] ){
    $response = wp_remote_get( add_query_arg( 'cnc',sanitize_text_field( md5( ABSPATH ) ),get_the_permalink( absint( $_POST['id'] ) ) ) );
    if( !is_wp_error( $response ) ){
      echo wp_remote_retrieve_body( $response );
    }
  }
  else{
    $post = get_post( absint( $_POST['id'] ) );
    if( $post ){
      if( class_exists( 'WPBMap' ) ) WPBMap::addAllMappedShortcodes();
      if( class_exists( 'EOSBMap' ) ) EOSBMap::addAllMappedShortcodes();
      echo do_shortcode( apply_filters( 'the_content',$post->post_content ) );
    }
  }
  die();
  exit;
}
