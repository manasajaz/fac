<!-- ===== PRICING CARDS ===== -->
<div class="py-10 lg:py-16 bg-[#F9F9F9] max-w-[1920px] mx-auto">
    <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2 md:py-8">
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
            <div class="lg:col-span-7 xl:col-span-8 md:col-span-8 col-span-12">
                <h2
                    class="leading-[1] text-[#282828] lg:text-[40px] md:text-[32px] text-[24px] lg:mb-4 mb-2 syne-semibold">
                    Our customized packages meet the compliance
                </h2>
            </div>
        </div>
        <div class="grid grid-cols-12 lg:gap-8 gap-4 mt-4 lg:mt-8 flex justify-center">
            <?php
            // Define an array of pricing packages
            $packages = [
                [
                    'title' => 'Starter package',
                    'price' => 30,
                    'features' => [
                        'Rush filing service',
                        '100% accurate filing guarantee',
                        'Worry-Free Compliance',
                        'Operating agreement',
                        'Employer ID Number (EIN)',
                        'Business document template library',
                        'Domain name with privacy',
                        'AI website builder',
                        'Business email address',
                        'Premium Support'
                    ]
                ],
                [
                    'title' => 'Pro package',
                    'price' => 199,
                    'features' => [
                        'Rush filing service',
                        '100% accurate filing guarantee',
                        'Worry-Free Compliance',
                        'Operating agreement',
                        'Employer ID Number (EIN)',
                        'Business document template library',
                        'Domain name with privacy',
                        'AI website builder',
                        'Business email address',
                        'Premium Support'
                    ]
                ],
                [
                    'title' => 'Premium package',
                    'price' => 299,
                    'features' => [
                        'Rush filing service',
                        '100% accurate filing guarantee',
                        'Worry-Free Compliance',
                        'Operating agreement',
                        'Employer ID Number (EIN)',
                        'Business document template library',
                        'Domain name with privacy',
                        'AI website builder',
                        'Business email address',
                        'Premium Support'
                    ]
                ]
            ];
            // Loop through each package
            foreach ($packages as $index => $package) {
                $responsiveStyles = ($index === 2) ? ' lg:col-start-0 sm:col-start-4 ' : '';
            ?>
            <div class="lg:col-span-4 sm:col-span-6 col-span-12 group h-full <?php echo $responsiveStyles; ?>">
                <div
                    class="bg-[#fff] p-2 md:p-4 md:rounded-[35px] rounded-[25px] group-hover:bg-[#2A81EA] group-hover:shadow-lg transition-all duration-300 ease-in-out cursor-pointer h-full">
                    <div class="grid grid-cols-12 mx-auto justify-center">
                        <div class="col-span-12">
                            <ul class="flex flex-row justify-between items-center xl:mx-2 py-4 gap-2">
                                <li class="">

                                    <p
                                        class="text-[#1C1F24] md:text-[24px] text-[18px] syne-semibold leading-[1.1] block group-hover:text-[#fff] transition-all duration-300 ease-in-out max-w-[100px]">
                                        <?php echo $package['title']; ?>
                                    </p>

                                </li>
                                <li class="transition-all duration-300 ease-in-out">
                                    <p class="flex items-end text-[#1C1F24] medium group-hover:text-[#fff]">
                                        <span
                                            class="text-[30px] md:text-[60px] leading-none semi-bold md:tracking-[-4px] tracking-[-2px]">$<?php echo $package['price']; ?></span>
                                        <span
                                            class="text-[14px] md:text-[18px] text-[#5F656F] group-hover:text-[#fff] md:leading-[1.8]">.00</span>
                                    </p>
                                </li>
                            </ul>
                        </div>
                        <div class="col-span-12 lg:mt-6">
                            <div
                                class="bg-[#F4F4F4] py-8 px-6 md:rounded-[35px] rounded-[25px] text-center md:mt-0 mt-4">
                                <p class="text-[#787878] max-w-[350px] md:text-[14px] text-[12px] mb-4 text-left">
                                    Our team has a deep understanding of the unique challenges and opportunities
                                </p>
                                <ul
                                    class="flex flex-col gap-y-2 md:max-h-[250px] justify-start items-start mb-8 list-none">
                                    <?php foreach ($package['features'] as $feature) { ?>
                                    <li
                                        class="md:text-[14px] text-[12px] text-[#787878] leading-[1.5] text-start relative pl-6 before:content-[''] before:absolute before:left-0 before:top-1/2 before:-translate-y-1/2 before:bg-[url('assets/images/pricing-li.png')] before:bg-contain before:bg-no-repeat before:w-4 before:h-4">
                                        <?php echo $feature; ?>
                                    </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
    </div>
</div>
<!-- ===== PRICING CARDS ===== -->