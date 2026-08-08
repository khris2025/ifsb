jQuery(document).ready(function($) {
    // Menus JavaScript
    function closeOpenMenus(exceptTarget) {
        $('.show_submeniu').each(function() {
            if ($(this).attr('id') !== exceptTarget) {
                $(this).removeClass('show_submeniu').css({
                    'top': '-400px',
                    'visibility': 'hidden',
                    'opacity': '0'
                });
            }
        });

        if ($('.show_submeniu').length === 0) {
            $('#overlay').hide(); // Hide overlay when no menu is open
        }
    }

    $('.dropdown_menu').click(function() {
        var target = $(this).data('target');
        var targetDiv = $('#' + target + '.desktop_menu_item');
        closeOpenMenus(target);

        targetDiv.toggleClass('show_submeniu');
        if (targetDiv.hasClass('show_submeniu')) {
            targetDiv.css({
                'top': '90px',
                'visibility': 'visible',
                'opacity': '1'
            });
            $('#overlay').show(); // Show overlay
        } else {
            targetDiv.css({
                'top': '-300px',
                'visibility': 'hidden',
                'opacity': '0'
            });
            $('#overlay').hide(); // Hide overlay
        }
    });

    $(document).on('mouseup', function(e) {
        if (!$('.dropdown_menu').is(e.target) && $('.dropdown_menu').has(e.target).length === 0) {
            closeOpenMenus();
            $('#overlay').hide(); // Hide overlay when clicking outside
        }
    });
    // mobile menu
    $('#mobile_menu_button').click(function() {
        $('#mobile_menu').toggleClass('open');

        if ($('#mobile_menu').hasClass('open')) {
            $('#mobile_menu').css('transform', 'translateX(0%)');
            // disable scroll on body
            $('body').css('overflow', 'hidden');
        } else {
            $('#mobile_menu').css('transform', 'translateX(100%)');
            // enable scroll on body
            $('body').css('overflow', 'auto');
        }
    });
    $('#mobile_menu .dropdown_menu_mobile').click(function(e) {
        e.stopPropagation(); // Prevent the click event from bubbling up to the parent elements
    
        var targetm = $(this).data('target');
        var targetDivM = $('#' + targetm + '.sumbenu_mobile');    
    
        targetDivM.toggleClass('show_submeniu_mobile');
        if (targetDivM.hasClass('show_submeniu_mobile')) {
            targetDivM.css('transform', 'translateX(0%)');
        } else {
            targetDivM.css('transform', 'translateX(100%)');
        }
        $('.back_menu').click(function() {
            targetDivM.css('transform', 'translateX(100%)');
            targetDivM.removeClass('show_submeniu_mobile');
        });
    });


    /**
     *  For switch product on license page in mobile view
     * */
    $('.licenseToggleWrapper .licenseToggleTitle').click(function() {
        var targetId = $(this).data('target');
        toggleTab (targetId);

    });
    $('.mobileToggleSwitcherWrapper input.mobileToggleSwitcher').change(function() {
        var isChecked = $(this).prop('checked');
        var targetId = isChecked ? 'product-1' : 'product-0';
        toggleTab (targetId);
    });
    function toggleTab (targetId) {
        $('.licenseItem').removeClass('active');
        $('.licenseToggleTitle').removeClass('active');
        $('#' + targetId).addClass('active');
        $('.licenseToggleTitle[data-target="' + targetId + '"]').addClass('active');

        // Change switcher (checkbox)
        $('.mobileToggleSwitcher').prop('checked', targetId === 'product-1');
    }

    // Set height for license container
    var heightLicenseItem =  $('.licenseItem').height();
    $('.licenseItemsWrap').height(heightLicenseItem);

    $(window).on( 'scroll', function() {
        var heightLicenseItem =  $('.licenseItem').height();
        $('.licenseItemsWrap').height(heightLicenseItem);
    });


});

/**
 *  Trigger for forms with upload file (investigation)
 * */
document.addEventListener('DOMContentLoaded', function () {
    let checkInterval = setInterval(function () {
        let fileInput = document.querySelector('.form_w_upload_file input[type="file"]');

        if (fileInput) {
            // If found - clear interval
            clearInterval(checkInterval);

            // Add handler event, if found input[type=file]
            fileInput.addEventListener('change', function () {
                // Check if added file
                if (this.files && this.files[0]) {
                    this.classList.add('file-uploaded'); // Add class
                } else {
                    this.classList.remove('file-uploaded'); // Remove class
                }
            });
        }
    }, 500); // Check every 0.5 sec
});

// document.addEventListener('DOMContentLoaded', function() {
//     const tether = document.getElementById('tether_annoucement');
    
//     document.getElementById('close_tether').addEventListener('click', function(){
//         const tether = document.getElementById('tether_annoucement');
//         const header = document.getElementById('header');

//         tether.style.transition = 'opacity 0.3s ease';
//         tether.style.opacity = '0';

//         if (window.innerWidth < 700 ) {
//             setTimeout(() => {
//                 tether.style.display = 'none';
//                 // Adjust header height with specific amounts for different screen sizes
//                 header.style.height = (currentHeaderHeight - heightToSubtract) + 'px';
//             }, 300);
//         } 
//     });
// });