<footer class="py-6 lg:py-0 lg:pt-16 bg-[#282828] max-w-[1920px] mx-auto">
    <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
        <div class="grid grid-cols-12 lg:gap-8 gap-4 ">
            <div class="col-span-12 flex flex-col items-center lg:items-start lg:col-span-4 ">
               <div>
               <img src="assets/images/logo.png" alt="">
               </div>
                <p class="text-[#F9F9F9] text-center lg:text-start leading-[1.7] my-4 text-[12px] md:text-[14] lg:text-[16px] dmsans lg:max-w-[300px]">Lorem ipsum dolor sit amet consectetur adipiscing elit aliquam</p>
                <div class="flex gap-6 justify-center items-center lg:justify-start">
                    <a href="<?php echo facebookUrl()?>">
                        <img src="assets/images/facebook.png" alt="">
                    </a>

                     <a href="<?php echo twitterUrl()?>">
                        <img src="assets/images/Twitter.png" alt="">
                    </a>


                    <a href="<?php echo instagramUrl()?>">
                        <img src="assets/images/Instagram.png" alt="">
                    </a>

                    <a href="<?php echo linkedinUrl()?>">
                        <img src="assets/images/linkdin.png?v=1" alt="">
                    </a>

                     <a href="<?php echo youtubeUrl()?>">
                        <img src="assets/images/youtube.png" alt="">
                    </a> 
                </div>
            </div>

            <div class="col-span-6   sm:col-span-4  lg:col-span-3 ">
            
               <p class="mb-4 text-[#fff] text-[20px]  mb-5 md:mt-0 mt-5 2xl:text-[22px] dmsans font-semibold">
                   Services
                </p>
                <ul class="flex flex-col gap-y-4">
                    <li>
                        <a href="javascript:;" class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500">
                            Formation Plans
                        </a>
                    </li>
                    <li>
                        <a href="javascript:;" class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500">
                            Registered Agent
                        </a>
                    </li>
                    <li>
                        <a href="javascript:;" class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500">
                            Worry Compliance
                        </a>
                    </li>
                    <li>
                        <a href="javascript:;" class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500">
                            Operating Agreement
                        </a>
                    </li>
                    <li>
                        <a href="javascript:;" class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500">
                            Annual Reports
                        </a>
                    </li>
                </ul>
              

            </div>

            <div class="col-span-6   sm:col-span-4  lg:col-span-2 sm:ml-0 ml-auto">
                <div>
                <p class="mb-4 text-[#fff] text-[20px]  mb-5 md:mt-0 mt-5 2xl:text-[22px] dmsans font-semibold">
                    Links
                </p>
                <ul class="flex flex-col gap-y-4">
                    <li>
                        <a href="javascript:;" class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500">
                            Money Pro
                        </a>
                    </li>
                    <li>
                        <a href="javascript:;" class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500">
                            LLC Costs
                        </a>
                    </li>
                    <li>
                        <a href="javascript:;" class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500">
                            About
                        </a>
                    </li>
                    <li>
                        <a href="javascript:;" class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500">
                            Careers
                        </a>
                    </li>
                    <li>
                        <a href="javascript:;" class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500">
                            Grants
                        </a>
                    </li>
                </ul>
                </div>
                

            </div>


            <div class="col-span-12  sm:col-span-4 lg:col-span-3">
                <p class="mb-4 text-[#fff] text-[20px]  mb-5 md:mt-0 mt-5 2xl:text-[22px] dmsans font-semibold">
                Contact Us
                </p>
                <ul class="flex flex-col gap-y-4 ">
                <li class=" ">
                        <a href="mailto:<?php echo contactEmail() ?>" class="flex  justify-start items-center gap-2 ">
                            <img src="assets/images/email-icon.png" class="lg:h-[14px] h-[12px]" alt="">
                            <span class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500"><?php echo contactEmail() ?></span>
                        
                        </a>
                    </li>
                    <li class="">
                        <a href="tel:<?php echo phoneNumberLink() ?>"  class="flex  justify-start items-center gap-2 ">
                            <img src="assets/images/phone-icon.png" class="lg:h-[14px] h-[12px]" alt="">
                            <span class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500"><?php echo phoneNumberDisplay() ?></span>
                        
                        </a>
                    </li>
                   
                    <li class="">
                        <a href="javascript:; "  class="flex  justify-start items-center gap-2 ">
                            <img src="assets/images/email-icon.png" class="lg:h-[14px] h-[12px]" alt="">
                            <span class="dmsans hover:ml-2 text-[#FFFFFF] hover:text-[#2A81EA] lg:text-[16px] text-[14px] transition-all ease-in-out duration-500 sm:max-w-[200px]"><?php echo contactAddress() ?></span>
                        
                        </a>
                    </li>
                   
                </ul>
            </div>

        </div>
    </div>

    <div class="bg-[#909090] h-[2px] mt-6 lg:mt-16"></div>

    <div class="max-w-[1280px] py-2 md:py-6 mx-auto 2xl:px-0 px-2">
    <a href="javascript:;" class="text-[#909090]  xl:text-[16px] md:text-[14px] text-[12px] ">Copyright <span class="medium"> File a Company</span> , All Rights Reserved</a>
</div>
   

</footer>
<script src="assets/js/lib.js"></script>
<script src="assets/js/script.js"></script>

</body>

</html>