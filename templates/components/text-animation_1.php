<?php
$theme_setting_path = get_template_directory() . '/inc/theme-setting.php';
if (file_exists($theme_setting_path)) {
    $content = include $theme_setting_path;
}
?>

<div class="content__title" data-splitting data-effect1>
    <?php echo $content['home_title_line1']; ?>
    <br />
    <?php echo $content['home_title_line2']; ?>
</div>

<script>
    jQuery(document).ready(function($) {
        Splitting();
        loadingBigTextHomeWeb();
    });

    function loadingBigTextHomeWeb() {
        const titles = document.querySelectorAll(
            ".content__title[data-splitting][data-effect1]"
        );

        if (!titles.length) return;

        titles.forEach((title) => {
            const chars = title.querySelectorAll(".char");
            if (!chars.length) return;

            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: title,
                    start: "center bottom",
                    end: "bottom top",
                },
            });

            tl.fromTo(
                chars, {
                    willChange: "transform, filter",
                    transformOrigin: "50% 100%",
                    scale: (i) => {
                        const mid = Math.ceil(chars.length / 2);
                        const factor = i < mid ? i : mid - Math.abs(mid - i) - 1;
                        return gsap.utils.mapRange(0, mid, 0.5, 2.1, factor);
                    },
                    y: (i) => {
                        const mid = Math.ceil(chars.length / 2);
                        const factor = i < mid ? i : mid - Math.abs(mid - i) - 1;
                        return gsap.utils.mapRange(0, mid, 0, 60, factor);
                    },
                    rotation: (i) => {
                        const mid = Math.ceil(chars.length / 2);
                        const factor = i < mid ? i : mid - Math.abs(mid - i) - 1;
                        return i < mid ?
                            gsap.utils.mapRange(0, mid, -4, 0, factor) :
                            gsap.utils.mapRange(0, mid, 0, 4, factor);
                    },
                    filter: "blur(12px) opacity(0)",
                }, {
                    y: 0,
                    rotation: 0,
                    scale: 1,
                    filter: "blur(0px) opacity(1)",
                    duration: 1.3,
                    ease: "power2.inOut",
                    stagger: {
                        amount: 0.15,
                        from: "center",
                    },
                }
            );
        });
    }
</script>