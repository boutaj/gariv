$(function () {
    
    /* Scroll to Top */

    window.onscroll = function () {
        // Calling scroll function
        scrollFunction();
    };

    let topButton = document.querySelector('.top');

    function scrollFunction() {
        if (document.body.scrollTop > 70 || document.documentElement.scrollTop > 70) {
            topButton.style.display = "block";
        }
        else {
            topButton.style.display = "none";
        }
    }

    topButton.onclick = function () {
        topFunction();
    }

    function topFunction() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    }


});
