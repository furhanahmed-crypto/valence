<?php
/**
 * ACCOUNT – My Account, part 12: Front-end script for the account area (inline, only on pages that need it).
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================
// STYLES
// ============================================

add_action('wp_enqueue_scripts', function() {
    if (!function_exists('valance_vac_should_load_inline_assets') || !valance_vac_should_load_inline_assets()) return;

    $js = '
(function($){
if(!$)return;
var ajax="' . admin_url('admin-ajax.php') . '";

// Mobile menu
$("#vacMenuToggle").on("click",function(){
    $(".vac-side").addClass("open");
    $("#vacOverlay").addClass("show");
});
$("#vacOverlay,.vac-menu-item").on("click",function(){
    $(".vac-side").removeClass("open");
    $("#vacOverlay").removeClass("show");
});

// Auth tabs
$(".vac-auth-tab").on("click",function(){
    var t=$(this).data("tab");
    $(".vac-auth-tab").removeClass("active");
    $(this).addClass("active");
    $(".vac-auth-panel").removeClass("active");
    $("#vac-"+t).addClass("active");
});

// Toggle password
$(".vac-toggle-pw").on("click",function(){
    var i=$(this).siblings("input");
    i.attr("type",i.attr("type")==="password"?"text":"password");
});

// Password strength
$("#regPassword,#newPw").on("input",function(){
    var v=$(this).val(),s=$(this).closest(".vac-field").find(".vac-pw-strength");
    s.removeClass("weak medium strong");
    if(v.length>=8){
        if(/[A-Z]/.test(v)&&/[0-9]/.test(v)&&/[a-z]/.test(v)){s.addClass("strong");}
        else if(/[A-Z]/.test(v)||/[0-9]/.test(v)){s.addClass("medium");}
        else{s.addClass("weak");}
    }else if(v.length>0){s.addClass("weak");}
});

// Wishlist remove
$(".vac-wishlist-remove").on("click",function(){
    var $i=$(this).closest(".vac-wishlist-item"),id=$(this).data("id");
    $.post(ajax,{action:"vac_wishlist",product_id:id},function(r){
        if(r.success)$i.fadeOut(300,function(){$(this).remove();});
    });
});

// Add to cart
$(".vac-add-cart").on("click",function(){
    var $b=$(this),id=$b.data("id");
    $b.text("Adding...");
    $.post(wc_add_to_cart_params.wc_ajax_url.replace("%%endpoint%%","add_to_cart"),{product_id:id,quantity:1},function(r){
        $b.text("Added!");
        $(document.body).trigger("added_to_cart",[r.fragments,r.cart_hash,$b]);
    });
});

// Track search
$("#vacTrackBtn").on("click",function(){
    var v=$("#vacTrackInput").val().trim();
    if(v)window.location.href="?tab=tracking&order="+v;
});
$("#vacTrackInput").on("keypress",function(e){
    if(e.which===13){$("#vacTrackBtn").click();}
});

// Login form
$("#vacLoginForm").on("submit",function(e){
    e.preventDefault();
    var $f=$(this),$m=$f.find(".vac-form-msg"),$b=$f.find("button[type=submit]");
    $b.prop("disabled",true).find("span").text("Signing in...");
    $m.removeClass("error success").hide();
    $.post(ajax,{
        action:"vac_login",
        nonce:$f.find("[name=vac_login_nonce]").val(),
        user_login:$f.find("[name=user_login]").val(),
        user_password:$f.find("[name=user_password]").val(),
        remember:$f.find("[name=remember]").is(":checked")?1:0
    },function(r){
        if(r.success){window.location.href=r.data.redirect;}
        else{$m.addClass("error").text(r.data).show();$b.prop("disabled",false).find("span").text("Sign In");}
    });
});

// Register form
$("#vacRegisterForm").on("submit",function(e){
    e.preventDefault();
    var $f=$(this),$m=$f.find(".vac-form-msg"),$b=$f.find("button[type=submit]");
    $b.prop("disabled",true).find("span").text("Creating...");
    $m.removeClass("error success").hide();
    $.post(ajax,{
        action:"vac_register",
        nonce:$f.find("[name=vac_register_nonce]").val(),
        first_name:$f.find("[name=first_name]").val(),
        last_name:$f.find("[name=last_name]").val(),
        user_email:$f.find("[name=user_email]").val(),
        phone:$f.find("[name=phone]").val(),
        user_password:$f.find("[name=user_password]").val()
    },function(r){
        if(r.success){window.location.href=r.data.redirect;}
        else{$m.addClass("error").text(r.data).show();$b.prop("disabled",false).find("span").text("Create Account");}
    });
});

})(jQuery);
';

    wp_register_script('vac-js', '', ['jquery'], '', true);
    wp_enqueue_script('vac-js');
    wp_add_inline_script('vac-js', $js);
});
