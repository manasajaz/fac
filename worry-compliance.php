<?php include('includes/header.php') ?>
<?php include('includes/navbar.php') ?>


<!--===== HERO SECTION ===== -->
<div class=" bg-[#282828] relative overflow-hidden max-w-[1920px] mx-auto">
  <img src="assets/images/about-main-1.png" class="hidden lg:block w-6/12 h-full  object-cover absolute right-0 z-[10]" alt="">
  <img src="assets/images/line-8.png" class=" sm:block hidden absolute bottom-0 left-0 w-3/12" alt="">
  <!-- <img src="assets/images/line-5.png" class=" lg:block hidden absolute bottom-0 left-0 w-2/12" alt=""> -->
  <img src="assets/images/line-9.png" class=" lg:block hidden absolute bottom-0 left-1/2 transform -translate-x-1/2 " alt="">
  <div class="absolute bottom-1/3 left-1/2 -translate-x-1/2 translate-y-1/3 z-[40] hidden lg:block">
    <div class="bg-white bg-opacity-20 backdrop-filter backdrop-blur-sm rounded-md w-48 h-72 relative overflow-hidden">
      <img src="assets/images/hero-blur.png" class="absolute inset-0 w-full h-full object-cover clip-shape" alt="Clipped Image">
    </div>
  </div>
  <div class="2xl:max-w-[1280px] 2xl:mx-auto max-w-[1600px]  sm:py-0 py-6 lg:py-16 lg:min-h-[600px]">
    <div class="grid grid-cols-12 max-w-[1280px] px-2   mx-auto lg:gap-8 gap-4 items-center">
      <div class="col-span-12 sm:col-span-6   md:pl-0 pl-2 realtive">
        <img src="assets/images/hero-heart-element.png" class="hidden lg:block absolute top-0 -left-10  w-48" alt="">
        <h1 class="text-[#F9F9F9] syne-semibold   lg:text-[48px] md:text-[36px] text-[28px] leading-none max-w-[600px] break-word">Worry-Free Compliance Service For All Of You</h1>
        <p class="text-[#F9F9F9]   leading-[1.7] my-4 xl:text-[16px] md:text-[14px] text-[12px] lg  lg:max-w-[380px] mt-6  lg:mt-24">Aliquam aliquet duis odio diam malesuada amet vel neque. Malesuada mi cum ibendum neque integer interdum aenean.</p>
        <a href="
										<?php echo phoneNumberLink() ?>" class="">
          <div class="inline-block group overflow-hidden relative border border-[#2A81EA] bg-transparent text-[#fff] 2xl:text-[16px] text-[14px] lg:py-4 py-3 xl:px-8 px-4  rounded-full
                     transition-all ease-in-out duration-300">
            <span class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-50px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[120%] group-hover:opacity-[0.5]"></span>
            <span class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-100px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[200%] group-hover:opacity-[0.5]"></span> See Schedule
          </div>
        </a>
      </div>
      <div class="col-span-12 sm:col-span-6">
        <img src="assets/images/about-main-1.png" class="block lg:hidden " alt="">
      </div>
    </div>
  </div>
</div>
<!--===== HERO SECTION ===== -->



<!-- ===== WHAT WE DO 1 ===== -->
<div class="py-10 lg:py-16 bg-[#F9F9F9] max-w-[1920px] mx-auto">
    <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2 py-8">
        <div class="grid grid-cols-12 lg:gap-8 gap-4 mb-4 lg:mb-0">
            <div class="lg:col-span-3 xl:col-span-2 md:col-span-4 col-span-12">
                <div class="group cursor-pointer">
                    <p class="text-[#8D8D8D] lg:text-[18px] md:text-[16px] text-[14px] medium group-hover:text-[#2A81EA]">
                        <span class="w-[14px] h-[14px] rotate-45 mr-4 bg-[#8D8D8D] inline-block group-hover:-rotate-45 group-hover:bg-[#2A81EA] transition-all duration-300 ease-in-out"></span>
                        WHAT WE DO
                    </p>
                </div>
            </div>
            <div class="lg:col-span-7 xl:col-span-8 md:col-span-8 col-span-12">
                <h2
                    class="leading-[1] text-[#282828] lg:text-[40px] md:text-[32px] text-[24px] lg:mb-4 mb-2 syne-semibold">
                    Peace of Mind, All the Time and keeps your business protected
                </h2>
            </div>
        </div>
      
        <div class="grid grid-cols-12 gap-4 mt-6">
     <div class="col-span-12 sm:col-span-6 bg-[#FFFFFF] p-2 rounded-[20px] flex flex-col sm:flex-row gap-3 hover:shadow-lg hover:scale-[1.03] transition-all duration-300 ease-in-out">
        <div class="w-full sm:w-1/5 flex justify-center items-center">
            <img src="assets/images/worry-p-icon-1.png" class="w-3/12 sm:w-9/12" alt="">
        </div>
        <div class="bg-[#F3F3F3] rounded-[20px] p-4 w-full sm:w-4/5">

        <h2 class="text-[#282828] syne-semibold lg:text-[24px] text-[18px]">Covers annual reports</h2>

         <p class="text-[#282828] xl:text-[16px] md:text-[14px] text-[12px] ">Our team handles all your ongoing state filings so you don’t have to worry about deadlines or making costly errors.</p>
                       
        </div>
    </div>

    <div class="col-span-12 sm:col-span-6 bg-[#FFFFFF] p-2 rounded-[20px] flex flex-col sm:flex-row gap-3 hover:shadow-lg hover:scale-[1.03] transition-all duration-300 ease-in-out">
        <div class="w-full sm:w-1/5 flex justify-center items-center">
            <img src="assets/images/worry-p-icon-2.png" class="w-3/12 sm:w-9/12" alt="">
        </div>
        <div class="bg-[#F3F3F3] rounded-[20px] p-4 w-full sm:w-4/5">

        <h2 class="text-[#282828] syne-semibold lg:text-[24px] text-[18px]">Makes changes easy</h2>

         <p class="text-[#282828] xl:text-[16px] md:text-[14px] text-[12px] ">Get two yearly amendment filings to easily update your business documents if you change the name, address, or ownership.</p>
                       
        </div>
    </div>


    <div class="col-span-12 sm:col-span-6 bg-[#FFFFFF] p-2 rounded-[20px] flex flex-col sm:flex-row gap-3 hover:shadow-lg hover:scale-[1.03] transition-all duration-300 ease-in-out">
        <div class="w-full sm:w-1/5 flex justify-center items-center">
            <img src="assets/images/worry-p-icon-3.png" class="w-3/12 sm:w-9/12" alt="">
        </div>
        <div class="bg-[#F3F3F3] rounded-[20px] p-4 w-full sm:w-4/5">

        <h2 class="text-[#282828] syne-semibold lg:text-[24px] text-[18px]">Helps keep your good standing</h2>

         <p class="text-[#282828] xl:text-[16px] md:text-[14px] text-[12px] ">Get support from our team of compliance experts should your business ever fall out of good standing with the state.</p>
                       
        </div>
    </div>

    <div class="col-span-12 sm:col-span-6 bg-[#FFFFFF] p-2 rounded-[20px] flex flex-col sm:flex-row gap-3 hover:shadow-lg hover:scale-[1.03] transition-all duration-300 ease-in-out">
        <div class="w-full sm:w-1/5 flex justify-center items-center">
            <img src="assets/images/worry-p-icon-4.png" class="w-3/12 sm:w-9/12" alt="">
        </div>
        <div class="bg-[#F3F3F3] rounded-[20px] p-4 w-full sm:w-4/5">

        <h2 class="text-[#282828] syne-semibold lg:text-[24px] text-[18px]">Never miss a deadline</h2>

         <p class="text-[#282828] xl:text-[16px] md:text-[14px] text-[12px] ">Compliance calendar helps keep track of important due dates in one convenient place so you’re always on top of deadlines.</p>
                       
        </div>
    </div>
</div>

    </div>
</div>
</div>
<!-- ===== WHAT WE DO 1 ===== -->




<!-- ===== CTA ===== -->
<div class="py-8 lg:py-16 bg-[#2A81EA] max-w-[1920px] mx-auto">
    <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
        <div class="grid grid-cols-12 lg:gap-8 gap-4">
            <div class="col-span-2  ">
                <div class="bg-[#F9F9F9] h-[2px]"></div>
            </div>
            <div class="col-span-12 lg:col-span-7 xl:col-span-8  ">
                <h2 class="leading-[1] text-[#F9F9F9] lg:text-[40px] md:text-[32px] text-[24px] lg:mb-4 mb-2 syne-semibold">
                Start a business with compliance & Stay compliant with all state requirements
                </h2>

            </div>
            <div class="col-span-12 lg:col-span-3 xl:col-span-2  lg:flex lg:justify-end">
                <a href="javascript:;" class="">
                    <div class="w-fit group overflow-hidden relative border border-[#F9F9F9] bg-transparent text-[#F9F9F9] 2xl:text-[16px] text-[14px] lg:py-4 py-3 lg:px-6 px-3  rounded-full
                                         transition-all ease-in-out duration-300">
                        <span class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-50px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[120%] group-hover:opacity-[0.5]">
                        </span>
                        <span class="bg-[#fff] h-[155px] opacity-0 absolute top-[-50px] rotate-[35deg] w-[30px] left-[-100px] transition-all duration-[1200ms] ease-[cubic-bezier(0.19, 1, 0.22, 1)] group-hover:left-[200%] group-hover:opacity-[0.5]">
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


<!-- ===== WHAT WE DO  2===== -->
<div class="py-10 lg:py-16 bg-[#F9F9F9] max-w-[1920px] mx-auto">
    <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2 py-8">
        <div class="grid grid-cols-12 lg:gap-8 gap-4 mb-4 lg:mb-0">
            <div class="lg:col-span-3 xl:col-span-2 md:col-span-4 col-span-12">
                <div class="group cursor-pointer">
                    <p class="text-[#8D8D8D] lg:text-[18px] md:text-[16px] text-[14px] medium group-hover:text-[#2A81EA]">
                        <span class="w-[14px] h-[14px] rotate-45 mr-4 bg-[#8D8D8D] inline-block group-hover:-rotate-45 group-hover:bg-[#2A81EA] transition-all duration-300 ease-in-out"></span>
                        WHAT WE DO
                    </p>
                </div>
            </div>
            <div class="lg:col-span-7 xl:col-span-6 md:col-span-8 col-span-12">
                <h2
                    class="leading-[1] text-[#282828] lg:text-[40px] md:text-[32px] text-[24px] lg:mb-4 mb-2 syne-semibold">
                    All-in-one company formation services
                </h2>
            </div>
        </div>

        <?php
$services = [
    [
        "icon" => "assets/images/formation-icon-1.png",
        "title" => "U.S. Business Formation Filings",
        "description" => "Starting in 2024, companies must file a BOI report. We manage this filing to keep you aligned with new regulations.",
    ],
    [
        "icon" => "assets/images/formation-icon-2.png",
        "title" => "Registered Agent Service",
        "description" => "Starting in 2024, companies must file a BOI report. We manage this filing to keep you aligned with new regulations.",
    ],
    [
        "icon" => "assets/images/formation-icon-3.png",
        "title" => "State and IRS Filings",
        "description" => "Starting in 2024, companies must file a BOI report. We manage this filing to keep you aligned with new regulations.",
    ],
   
];
?>
<div class="grid grid-cols-12 gap-4 lg:gap-12 lg:mt-24 justify-items-center">
    <?php foreach ($services as $index => $service): ?>
        <?php 
            
            $responsiveStyles = ($index === 2) ? 'lg:col-start-0 sm:col-start-6' : '';
        ?>
       <div class="col-span-12 sm:col-span-6 lg:col-span-4 <?= $responsiveStyles ?>">
    <div class=" p-6 rounded-[20px] group hover:shadow-lg transition-all duration-300 ease-in-out">
        
        <div class="bg-[#2A81EA] p-3 rounded-[15px] inline-block group-hover:bg-[#1B5FB4] transition-all duration-300 ease-in-out">
            <img src="<?= $service['icon'] ?>" class="h-8 w-8 group-hover:scale-110 transform transition-transform duration-300 ease-in-out" alt="">
        </div> 
        <h2 class="text-[#282828] syne-semibold lg:text-[24px] text-[18px] py-3 max-w-[180px] lg:max-w-[240px] break-words ">
            <?= $service['title'] ?>
        </h2>
        
        <p class="text-[#68718B] xl:text-[16px] md:text-[14px] text-[12px] group-hover:text-[#4B5563] transition-colors duration-300 ease-in-out">
            <?= $service['description'] ?>
        </p>
    </div>
</div>

    <?php endforeach; ?>
</div>


    </div>
</div>

<!-- ===== WHAT WE DO 2 ===== -->



<!-- ===== NEWSLETTER ===== -->
<?php include('includes/newsletter.php') ?>
<!-- ===== NEWSLETTER ===== -->

<!-- ===== FOOTER CTA ===== -->
<?php include('includes/footer-cta.php') ?>
<!-- ===== FOOTER CTA ===== -->



<?php include('includes/footer.php') ?>