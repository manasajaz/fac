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
                    Kickstart your nonprofit corporation</h1>
                <p
                    class="text-[#F9F9F9]   leading-[1.7] my-4 xl:text-[16px] md:text-[14px] text-[12px] lg  lg:max-w-[380px] mt-6  lg:mt-24">
                    Register a copyright to protect your creative work, stay in control of how it's used, and take
                    action against infringement. Starts at $114 + filing fees.</p>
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

<!-- ===== PRICING CARDS Start ===== -->
<?php include('includes/packages.php') ?>
<!-- ===== PRICING CARDS End ===== -->

<!-- ===== WHAT WE DO  ===== -->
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
        "title" => "Get started in minutes",
        "description" => "You can register your nonprofit organization in 3 easy steps with the leader in online business formation. We'll assemble your documents and file them directly with the Secretary of State.",
    ],
    [
       "icon" => "assets/images/operating-icon-1.png",
        "title" => "Set it up right",
        "description" => "Our tools offer step-by-step guidance to help you launch your nonprofit. We can file it with the state and apply for tax-exempt status as a 501(c)(3) organization at the same time.",
    ],
    [
       "icon" => "assets/images/operating-icon-1.png",
        "title" => "Get the help you need",
        "description" => "You get lifetime customer support and 100% customer satisfaction guaranteed. And we offer access to a network of attorneys to guide your launch and help your nonprofit grow.",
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
                class=" col-span-12 sm:col-span-6 lg:col-span-3 lg:col-start-<?= 3 + ($index * 3) ?> <?= $responsiveStyles ?> ">
                <div
                    class="bg-[#FFFFFF] px-6 py-6 lg:py-12 rounded-[20px] h-full flex flex-col hover:shadow-lg transition-all duration-300 ease-in-out ">
                    <div class="inline-block">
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

<!-- ===== WHAT WE DO  ===== -->

<!-- ===== CTA ===== -->
<div class="py-8 lg:py-16 bg-[#2A81EA] max-w-[1920px] mx-auto">
    <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
        <div class="grid grid-cols-12 lg:gap-8 gap-4">
            <div class="col-span-2  ">
                <div class="bg-[#F9F9F9] h-[2px]"></div>
            </div>
            <div class="lg:col-span-8  col-span-12">
                <h2
                    class="leading-[1] text-[#F9F9F9] lg:text-[40px] md:text-[32px] text-[24px] lg:mb-4 mb-2 syne-semibold">
                    Start your LLC with the industry leader in online business formation
                </h2>

            </div>
            <div class="lg:col-span-2 col-span-12 lg:flex lg:justify-end">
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
<!-- ===== CTA ===== -->


<!-- ===== EMPOWERING YOUR BUSINESS ===== -->
<div class="py-10 lg:py-16 bg-[##F9F9F9] max-w-[1920px] mx-auto relative ">
    <div class="hidden lg:block absolute top-0 left-0 h-full w-7/12">
        <div class="group relative  h-full">
            <img src="assets/images/formation-img-1.png" class=" h-full w-full object-cover" alt="">
            <div
                class="absolute bottom-0 left-0 w-0 h-0 bg-gray-500 bg-opacity-50 transition-all duration-500 group-hover:w-full group-hover:h-full">
            </div>
        </div>
    </div>
    <div class=" mx-auto 2xl:px-0 px-2 ">
        <div class="grid grid-cols-12 lg:gap-8 gap-4">

            <div
                class="col-span-12 sm:col-span-6 lg:col-span-7 flex justify-center items-center h-full order-2 sm:order-1">
                <div class="group relative h-full ">
                    <img src="assets/images/formation-img-1.png" class="block lg:hidden h-full w-full object-cover"
                        alt="">
                    <div
                        class="absolute bottom-0 left-0 w-0 h-0 bg-gray-500 bg-opacity-50 transition-all duration-500 group-hover:w-full group-hover:h-full">
                    </div>
                </div>
            </div>
            <div class="col-span-12 sm:col-span-6  lg:col-span-5  lg:p-6  h-full  order-1 sm:order-2">
                <h2 class="leading-[1] text-[#282828] md:text-[28px] sm:text-[24px] text-[20px]  syne-semibold">
                    What is a nonprofit? </h2>
                <p class="text-[#282828] xl:text-[16px] md:text-[14px] text-[12px] py-4 md:py-6 lg:py-8"> Ut mattis
                    Nonprofit organizations are groups organized for a good cause rather than for profit. None of a
                    nonprofit organization's income is distributed to its members, directors, or officers.</p>
                <h2 class="leading-[1] text-[#282828] md:text-[28px] sm:text-[24px] text-[20px]  syne-semibold">
                    What causes are eligible for a tax-exempt designation? </h2>
                <p class="text-[#282828] xl:text-[16px] md:text-[14px] text-[12px] py-4 md:py-6 lg:py-8"> Ut mattis
                    A nonprofit designation and a tax-exempt status are given only to nonprofit organizations that
                    further certain causes. For example, organizations with religious, scientific, charitable,
                    educational, literary, sports competition, cruelty-prevention, or public safety purposes would
                    qualify.</p>

                <a href="javascript:;" class="">
                    <div
                        class="my-6 w-fit group overflow-hidden relative border border-[#282828] bg-transparent text-[#282828] 2xl:text-[16px] text-[14px] lg:py-4 py-3 lg:px-6 px-3 rounded-full transition-all ease-in-out duration-300">
                        <span
                            class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-50px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[120%] group-hover:opacity-[0.5]"></span>
                        <span
                            class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-100px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[200%] group-hover:opacity-[0.5]"></span>
                        Learn more <img src="assets/images/btn-arr.png" class="inline ml-2 w-[15px]" alt="">
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- ===== EMPOWERING YOUR BUSINESS ===== -->


<!-- ===== NEWSLETTER Start ===== -->
<?php include('includes/newsletter.php') ?>
<!-- ===== NEWSLETTER End ===== -->

<!-- ===== FOOTER CTA Start ===== -->
<?php include('includes/footer-cta.php') ?>
<!-- ===== FOOTER CTA End ===== -->

<!-- ===== FOOTER Start ===== -->
<?php include('includes/footer.php') ?>
<!-- ===== FOOTER End ===== -->