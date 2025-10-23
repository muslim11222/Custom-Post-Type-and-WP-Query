<?php 
/**
 * Plugin Name: Custom Post Type
 * Description: Registers a custom post type for product
 * Version: 1.0
 * Author: Muslim khan
 * text domain: custom-post-type
 */

 if( ! defined( 'ABSPATH' ) ) {
     exit; // Exit if accessed directly
 }

class Custom_post_type_CPT{

     public function __construct() {
          add_action('init', array($this, 'register_custom_post_type'));
          add_shortcode('display_products', array($this, 'display_products_shortcode'));
     }

     /**
      * display_products_shortcode
      */
      public function display_products_shortcode() {

          ob_start();
         require_once __DIR__ . '/templates/display-products.php';

         return ob_get_clean();
      }

     /**
      * Register Custom Post Type
      */
     public function register_custom_post_type() {
          register_post_type('My_Post_Type', array(
               'public' => true,
               'labels' => array(
                    'name'          => __('My Post Types',  'custom-post-type'),
                    'singular_name' => __('My Post Types', 'custom-post-type'),
                    'add_new'       => __( 'Add New product', 'custom-post-type' ), // sidebar এ
                    'add_new_item'  => __( 'Add New Product', 'custom-post-type' ),// Add New page title ak sathe dite hobe 
                    'edit_item'     => __( 'Edit Product', 'custom-post-type' ),
               ),

               'supports'     => array( 'title', 'editor', 'thumbnail' ),
               'rewrite'      => array(
                    'slug' => 'products',
               ),
               'show_in_rest' => true, // Gutenberg editor er jonno
          ));
     }
}
new Custom_post_type_CPT();

?>