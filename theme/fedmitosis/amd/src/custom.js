define(['jquery'], function($) {

    $('body').on('click', function (e) {
        $('[data-toggle="popover"]').each(function () {
            if (!$(this).is(e.target) && $(this).has(e.target).length === 0 && $('.popover').has(e.target).length === 0) {
                $(this).popover('hide');
            }
        });

        const mainmenu = document.querySelector(".mainmenu-container");
        if (mainmenu.classList.contains("active") &&
            !mainmenu.contains(e.target) &&
            !document.querySelector(".hamburger").contains(e.target)) {
            $('.mainmenu-container').removeClass('active');
            $('.hamburger').removeClass('d-none');
            $('.chevrondown-par').addClass('d-none');
            $(".global-container").removeClass('active');
        }
    });

    $(document).on("click", "#verticalMainMenuCollapse .hamburger", function() {
        $('.mainmenu-container, .global-container, .mainMenuToggle, .global-header, #page-footer').addClass('active');
        $('.hamburger').addClass('d-none');
        $('.chevrondown-par').removeClass('d-none');
        $('.secondary-logo').addClass('d-block');
        $('.mh-logo').addClass('d-none');
    });

    $(document).on("click", ".chevrondown", function() {
        $('.mainmenu-container, .global-container, .mainMenuToggle, .global-header, #page-footer').removeClass('active');
        $('.hamburger').removeClass('d-none');
        $('.chevrondown-par').addClass('d-none');
        $('.secondary-logo').removeClass('d-block');
        $('.mh-logo').removeClass('d-none');
        $('.cus-todo-block').removeClass('d-block');
        $('.cus-todo-block').addClass('d-none');
        $('.cus-bell-box').removeClass('d-none');
    });

    $(document).on("click", "#bellBox, .cus-doto", function() {
        if (!$('#verticalMainMenu, #verticalMainMenuCollapse, .mainMenuToggle').hasClass('active')) {
            $('#verticalMainMenu, #verticalMainMenuCollapse, .mainMenuToggle, .mainmenu-container, .global-container, .global-header, #page-footer').addClass('active');
            $('.secondary-logo').toggleClass('d-block');
            $('.cus-bell-box').removeClass('d-block');
            $('.hamburger, .mh-logo, .chevrondown-par').toggleClass('d-none');  
        }
        $('.global-container, .cus-todo-block, .cus-todo-block').toggleClass('d-block');           
        $('.cus-bell-box').toggleClass('d-none');
    });

    // Theme style and mode switch handlers
    $('#customSwitch1').on('change', function() {
        const mode = $(this).is(':checked') ? 'dark' : 'light';
        window.location.href = M.cfg.wwwroot + '/theme/fedmitosis/switchmode.php?mode=' + mode;
    });

    $('#themeSelect').on('change', function() {
        const selectedStyle = $(this).val();
        window.location.href = M.cfg.wwwroot + '/theme/fedmitosis/switchstyle.php?style=' + selectedStyle;
    });

    // Shape Animation
    const elements = document.querySelectorAll('.shape');
    const min = 1;
    const max = 1.5;
    let shapes;

    class Shape {
        constructor(el) {
            this.el = el;
            this.size = el.offsetWidth;
            this.x = Shape.random(0, window.innerWidth - this.size);
            this.y = Shape.random(0, window.innerHeight - this.size);
            this.vx = Shape.random(min, max);
            this.vy = Shape.random(min, max);
        }
        boundary() {
            if (this.x >= window.innerWidth - this.size) {
                this.vx *= -1;
                this.x = window.innerWidth - this.size;
            }
            if (this.y >= window.innerHeight - this.size) {
                this.vy *= -1;
                this.y = window.innerHeight - this.size;
            }
            if (this.x <= 0) {
                this.vx *= -1;
                this.x = 0;
            }
            if (this.y <= 0) {
                this.vy *= -1;
                this.y = 0;
            }
        }
        animate() {
            this.x += this.vx;
            this.y += this.vy;
            this.el.style.transform = `translate(${this.x}px, ${this.y}px)`;
            this.boundary();
        }

        // Move random() as a static method of Shape
        static random(min, max) {
            return Math.random() * (max - min) + min;
        }
    }

    function update() {
        shapes.forEach(shape => shape.animate());
        requestAnimationFrame(update);
    }

    function initShapes() {
        if (elements.length === 0) return;
        shapes = Array.from(elements, el => new Shape(el));
        update();
    }

$(document).on('click', '.coursetab', function (e) {
    e.preventDefault();

    const parent = this.closest('.courses-dropdown');
    const menu = parent.querySelector('.courses-dropdown-menu');

    if (!menu) return;

    const isOpen = menu.style.maxHeight && menu.style.maxHeight !== '0px';

    if (isOpen) {
        menu.style.maxHeight = '';
        parent.classList.remove('open');
    } else {
        menu.style.maxHeight = '200px';
        parent.classList.add('open');
    }
});

    $(document).ready(function() {
        initShapes();
    });
});

// Helper function
function goBack() {
    window.history.back();
}
