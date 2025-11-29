<?php include('includes/header.php') ?>
<?php include('includes/navbar.php') ?>

<!--===== HERO SECTION Start ===== -->
<div class=" bg-[#282828] relative overflow-hidden max-w-[1920px] mx-auto">
    <img src="assets/images/about-main-1.png"
        class="hidden lg:block w-6/12 h-full  object-cover absolute right-0 z-[10]" alt="">
    <img src="assets/images/line-8.png" class=" sm:block hidden absolute bottom-0 left-0 w-3/12" alt="">
    <!-- <img src="assets/images/line-5.png" class=" lg:block hidden absolute bottom-0 left-0 w-2/12" alt=""> -->
    <img src="assets/images/line-9.png" class=" lg:block hidden absolute bottom-0 left-1/2 transform -translate-x-1/2 "
        alt="">
    <div class="absolute bottom-1/3 left-1/2 -translate-x-1/2 translate-y-1/3 z-[40] hidden lg:block">
        <div
            class="bg-white bg-opacity-20 backdrop-filter backdrop-blur-sm rounded-md w-48 h-72 relative overflow-hidden">
            <img src="assets/images/hero-blur.png" class="absolute inset-0 w-full h-full object-cover clip-shape"
                alt="Clipped Image">
        </div>
    </div>
    <div class="2xl:max-w-[1280px] 2xl:mx-auto max-w-[1600px]  sm:py-0 py-6 lg:py-16 lg:min-h-[600px]">
        <div class="grid grid-cols-12 max-w-[1280px] px-2   mx-auto lg:gap-8 gap-4 items-center">
            <div class="col-span-12 sm:col-span-6   md:pl-0 pl-2 realtive">
                <img src="assets/images/hero-heart-element.png" class="hidden lg:block absolute top-0 -left-10  w-48"
                    alt="">
                <h1
                    class="text-[#F9F9F9] syne-semibold   lg:text-[48px] md:text-[36px] text-[28px] leading-none max-w-[600px] break-word">
                    Protect your work now, finish your patent later</h1>
                <p
                    class="text-[#F9F9F9]   leading-[1.7] my-4 xl:text-[16px] md:text-[14px] text-[12px] lg  lg:max-w-[380px] mt-6  lg:mt-24">
                    Take time to create while keeping competitors at bay. Market your invention as "patent pending" by
                    filing a provisional application. Starts at $199 + filing fees.</p>
                <a href="
										<?php echo phoneNumberLink() ?>" class="">
                    <div class="inline-block group overflow-hidden relative border border-[#2A81EA] bg-transparent text-[#fff] 2xl:text-[16px] text-[14px] lg:py-4 py-3 xl:px-8 px-4  rounded-full
                     transition-all ease-in-out duration-300">
                        <span
                            class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-50px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[120%] group-hover:opacity-[0.5]"></span>
                        <span
                            class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-100px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[200%] group-hover:opacity-[0.5]"></span>
                        See Schedule
                    </div>
                </a>
            </div>
            <div class="col-span-12 sm:col-span-6">
                <img src="assets/images/about-main-1.png" class="block lg:hidden " alt="">
            </div>
        </div>
    </div>
</div>
<!--===== HERO SECTION End ===== -->

<!-- ===== WHAT WE DO Start ===== -->
<div class="py-10 lg:py-16 bg-[#F9F9F9] max-w-[1920px] mx-auto">
    <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2 py-8">
        <div class="grid grid-cols-12 lg:gap-8 gap-4 mb-4 lg:mb-0">
            <div class="lg:col-span-3 xl:col-span-2 md:col-span-4 col-span-12">
                <div class="group cursor-pointer">
                    <p
                        class="text-[#8D8D8D] lg:text-[18px] md:text-[16px] text-[14px] medium group-hover:text-[#2A81EA]">
                        <span
                            class="w-[14px] h-[14px] rotate-45 mr-4 bg-[#8D8D8D] inline-block group-hover:-rotate-45 group-hover:bg-[#2A81EA] transition-all duration-300 ease-in-out"></span>
                        WHAT WE DO
                    </p>
                </div>
            </div>
            <div class="lg:col-span-7 xl:col-span-6 md:col-span-8 col-span-12">
                <h2
                    class="leading-[1] text-[#282828] lg:text-[40px] md:text-[32px] text-[24px] lg:mb-4 mb-2 syne-semibold">
                    Why start a provisional patent application
                </h2>
            </div>
        </div>

        <?php
$services = [
    [
        "icon" => "assets/images/operating-icon-1.png",
        "title" => "Get ahead of competitors",
        "description" => "Hold your place in line with the USPTO to make sure no one gets the rights to your patent by filing before you.",
    ],
    [
       "icon" => "assets/images/operating-icon-1.png",
        "title" => 'Promote as patent "pending"',
        "description" => 'Get the ability to label and market your invention as "patent pending" right away.',
    ],
    [
       "icon" => "assets/images/operating-icon-1.png",
        "title" => "Secure a priority filing date",
        "description" => "Establish a filing date before others—good for one year—and get time to complete your invention and utility patent application.",
    ],
   
];
?>
        <div class="grid grid-cols-12 gap-4 lg:gap-8 w-full lg:mt-16 ">
            <?php foreach ($services as $index => $service): ?>
            <?php 
            // Set the responsive styles conditionally
            $responsiveStyles = ($index === 2) ? 'lg:col-start-0 sm:col-start-4' : '';
        ?>
            <div
                class="text-center col-span-12 sm:col-span-6 lg:col-span-3 lg:col-start-<?= 3 + ($index * 3) ?> <?= $responsiveStyles ?> ">
                <div
                    class="bg-[#FFFFFF] px-6 py-6 lg:py-12 rounded-[20px] h-full flex flex-col hover:shadow-lg transition-all duration-300 ease-in-out ">
                    <div class="inline-block mx-auto">
                        <img src="<?= $service['icon'] ?>" class="h-10 w-10" alt="">
                    </div>
                    <h2
                        class="leading-none text-[#282828] syne-semibold lg:text-[24px] text-[18px] py-2 lg:py-6 max-w-[180px] lg:max-w-[220px] break-words">
                        <?= $service['title'] ?>
                    </h2>
                    <p class="text-[#282828] xl:text-[16px] md:text-[14px] text-[12px]   light">
                        <?= $service['description'] ?>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>



    </div>
</div>

<!-- ===== CTA Start===== -->
<div class="py-8 lg:py-16 bg-[#2A81EA] max-w-[1920px] mx-auto">
    <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
        <div class="grid grid-cols-12 lg:gap-8 gap-4">
            <div class="col-span-2  ">
                <div class="bg-[#F9F9F9] h-[2px]"></div>
            </div>
            <div class="lg:col-span-6  col-span-12">
                <h2
                    class="leading-[1] text-[#F9F9F9] lg:text-[40px] md:text-[32px] text-[24px] lg:mb-4 mb-2 syne-semibold">
                    Why choose File a Company to file your annual report?
                </h2>

            </div>
            <div class="lg:col-span-4 col-span-12 lg:flex lg:justify-end">
                <a href="javascript:;" class="">
                    <div class="w-fit group overflow-hidden relative border border-[#F9F9F9] bg-transparent text-[#F9F9F9] 2xl:text-[16px] text-[14px] lg:py-4 py-3 lg:px-6 px-3  rounded-full
                                         transition-all ease-in-out duration-300">
                        <span
                            class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-50px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[120%] group-hover:opacity-[0.5]">
                        </span>
                        <span
                            class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-100px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[200%] group-hover:opacity-[0.5]">
                        </span>
                        Get started
                        <img src="assets/images/btn-arr-white.png" class="inline ml-2 w-[15px]" alt="">
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- ===== CTA End===== -->


<!-- ===== provisional WHAT WE DO Start ===== -->

<div class="py-6 lg:py-12 bg-[#F9F9F9] max-w-[1920px] mx-auto ">
    <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2 ">
        <div class="grid grid-cols-12 items-center lg:gap-6 gap-4 mb-4 lg:mb-0">
            <div class="col-span-12 sm:col-span-6 order-2 sm:order-1 ">
                <img src="assets/images/tab-img-1.png" alt="">
            </div>
            <div class="col-span-12 sm:col-span-6  order-1 sm:order-2">
                <h2 class="leading-[1] text-[#282828] lg:text-[40px] md:text-[32px] text-[24px]  syne-semibold">
                    How to apply patent later
                </h2>


                <ul class="space-y-4 lg:space-y-8 py-4 lg:py-8">
                    <li>
                        <h2 class="leading-none text-[#282828] syne-semibold lg:text-[24px] text-[18px] mb-4">Answer
                            important questions about your invention</h2>
                        <p class="text-[#68718B] xl:text-[16px] md:text-[14px] text-[12px] max-w-[350px]">We'll walk you
                            through the application process step by step</p>
                    </li>

                    <li>
                        <h2 class="leading-none text-[#282828] syne-semibold lg:text-[24px] text-[18px] mb-4">Provide
                            everything yourself or get help from a pro</h2>
                        <p class="text-[#68718B] xl:text-[16px] md:text-[14px] text-[12px] max-w-[350px]">You'll have
                            the option to work with an illustrator to create technical drawings as well as an
                            independent attorney or agent to prepare the application.</p>
                    </li>

                    <li>
                        <h2 class="leading-none text-[#282828] syne-semibold lg:text-[24px] text-[18px] mb-4">We'll
                            e-file your application</h2>
                        <p class="text-[#68718B] xl:text-[16px] md:text-[14px] text-[12px] max-w-[350px]">We'll submit
                            your completed application with the U.S. Patent and Trademark Office.</p>
                    </li>

                </ul>

                <a href="javascript:;" class="">
                    <div class="w-fit group overflow-hidden relative border border-[#282828] bg-transparent text-[#282828] 2xl:text-[16px] text-[14px] lg:py-4 py-3 lg:px-6 px-3  rounded-full
                                         transition-all ease-in-out duration-300">
                        <span
                            class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-50px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[120%] group-hover:opacity-[0.5]">
                        </span>
                        <span
                            class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-100px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[200%] group-hover:opacity-[0.5]">
                        </span>
                        Learn More
                        <img src="assets/images/btn-arr-white.png" class="inline ml-2 w-[15px] invert" alt="">
                    </div>
                </a>
            </div>
        </div>
    </div>

</div>
<!-- ===== provisional WHAT WE DO End ===== -->



<!-- ===== PRICING CARDS Start ===== -->
<?php include('includes/packages.php') ?>
<!-- ===== PRICING CARDS End ===== -->

<!-- ===== NEWSLETTER Start ===== -->
<?php include('includes/newsletter.php') ?>
<!-- ===== NEWSLETTER End ===== -->

<!-- ===== FOOTER CTA Start ===== -->
<?php include('includes/footer-cta.php') ?>
<!-- ===== FOOTER CTA End ===== -->

<!-- ===== FOOTER Start ===== -->
<?php include('includes/footer.php') ?>
<!-- ===== FOOTER End ===== -->