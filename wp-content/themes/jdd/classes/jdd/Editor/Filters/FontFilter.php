<?php
    
    namespace jdd\Editor\Filters;
    
    class FontFilter extends \MediaTown\Frameworks\FrontendEditor\FilterAbstract{
        
        public function filter($input){
            $filteredInput = preg_replace('/\[fontWeightOpenSansLight\](.*?)\[\/fontWeightOpenSansLight\]/i', '<span style="font-family: Roboto; font-weight: 300;">$1</span>', $input);
            $filteredInput = preg_replace('/\[fontWeightOpenSansNormal\](.*?)\[\/fontWeightOpenSansNormal\]/i', '<span style="font-family: Roboto; font-weight: 400;">$1</span>', $filteredInput);
            $filteredInput = preg_replace('/\[fontWeightOpenSansSemiBold\](.*?)\[\/fontWeightOpenSansSemiBold\]/i', '<span style="font-family: Roboto; font-weight: 600;">$1</span>', $filteredInput);
            $filteredInput = preg_replace('/\[fontWeightOpenSansBold\](.*?)\[\/fontWeightOpenSansBold\]/i', '<span style="font-family: Roboto; font-weight: 700;">$1</span>', $filteredInput);
            
            $filteredInput = preg_replace('/\[fontWeightRobotoThin\](.*?)\[\/fontWeightRobotoThin\]/i', '<span style="font-family: Roboto; font-weight: 100;">$1</span>', $input);
            $filteredInput = preg_replace('/\[fontWeightRobotoLight\](.*?)\[\/fontWeightRobotoLight\]/i', '<span style="font-family: Roboto; font-weight: 300;">$1</span>', $filteredInput);
            $filteredInput = preg_replace('/\[fontWeightRobotoNormal\](.*?)\[\/fontWeightRobotoNormal\]/i', '<span style="font-family: Roboto; font-weight: 400;">$1</span>', $filteredInput);
            $filteredInput = preg_replace('/\[fontWeightRobotoSemiBold\](.*?)\[\/fontWeightRobotoSemiBold\]/i', '<span style="font-family: Roboto; font-weight: 500;">$1</span>', $filteredInput);
            $filteredInput = preg_replace('/\[fontWeightRobotoBold\](.*?)\[\/fontWeightRobotoBold\]/i', '<span style="font-family: Roboto; font-weight: 700;">$1</span>', $filteredInput);
            
            $filteredInput = preg_replace('/\[fontWeightRalewayLight\](.*?)\[\/fontWeightRalewayLight\]/i', '<span style="font-family: Raleway; font-weight: 300;">$1</span>', $filteredInput);
            $filteredInput = preg_replace('/\[fontWeightRalewayRegular\](.*?)\[\/fontWeightRalewayRegular\]/i', '<span style="font-family: Raleway; font-weight: 400;">$1</span>', $filteredInput);
            
            $filteredInput = preg_replace('/\[fontWeightLatoLight\](.*?)\[\/fontWeightLatoLight\]/i', '<span style="font-family: lato; font-weight: 300;">$1</span>', $filteredInput);
            $filteredInput = preg_replace('/\[fontWeightLatoNormal\](.*?)\[\/fontWeightLatoNormal\]/i', '<span style="font-family: lato; font-weight: 400;">$1</span>', $filteredInput);
            $filteredInput = preg_replace('/\[fontWeightLatoBold\](.*?)\[\/fontWeightLatoBold\]/i', '<span style="font-family: lato; font-weight: 700;">$1</span>', $filteredInput);
            
            return $filteredInput;
        }
        
        public static function filterHelp(){
            return 
                '<div class="well well-sm" style="font-size: 11px;">
                    <p><i class="fa fa-lightbulb-o"></i> Font BBCode: Helps to specify various font-weight. Please see the list below for available BBCode.</p>
                    <ul>
                        <li style="list-style-type: none; font-size: 12px; color: #555; margin: 2px 0px;"><strong>Open Sans:</strong></li>
                        <li><strong>[fontWeightOpenSansLight]</strong>&lt;text&gt;<strong>[/fontWeightOpenSansLight]</strong></li>
                        <li><strong>[fontWeightOpenSansNormal]</strong>&lt;text&gt;<strong>[/fontWeightOpenSansNormal]</strong></li>
                        <li><strong>[fontWeightOpenSansSemiBold]</strong>&lt;text&gt;<strong>[/fontWeightOpenSansSemiBold]</strong></li>
                        <li><strong>[fontWeightOpenSansBold]</strong>&lt;text&gt;<strong>[/fontWeightOpenSansBold]</strong></li>
                        
                        <li style="list-style-type: none; font-size: 12px; color: #555; margin: 2px 0px;"><strong>Roboto:</strong></li>
                        <li><strong>[fontWeightRobotoThin]</strong>&lt;text&gt;<strong>[/fontWeightRobotoThin]</strong></li>
                        <li><strong>[fontWeightRobotoLight]</strong>&lt;text&gt;<strong>[/fontWeightRobotoLight]</strong></li>
                        <li><strong>[fontWeightRobotoNormal]</strong>&lt;text&gt;<strong>[/fontWeightRobotoNormal]</strong></li>
                        <li><strong>[fontWeightRobotoSemiBold]</strong>&lt;text&gt;<strong>[/fontWeightRobotoSemiBold]</strong></li>
                        <li><strong>[fontWeightRobotoBold]</strong>&lt;text&gt;<strong>[/fontWeightRobotoBold]</strong></li>
                        
                        <li style="list-style-type: none; font-size: 12px; color: #555; margin: 2px 0px;"><strong>Raleway:</strong> </li>
                        <li><strong>[fontWeightRalewayLight]</strong>&lt;text&gt;<strong>[/fontWeightRalewayLight]</strong></li>
                        <li><strong>[fontWeightRalewayRegular]</strong>&lt;text&gt;<strong>[/fontWeightRalewayRegular]</strong></li>
                        
                        <li style="list-style-type: none; font-size: 12px; color: #555; margin: 2px 0px;"><strong>Lato:</strong> </li>
                        <li><strong>[fontWeightLatoLight]</strong>&lt;text&gt;<strong>[/fontWeightLatoLight]</strong></li>
                        <li><strong>[fontWeightLatoNormal]</strong>&lt;text&gt;<strong>[/fontWeightLatoNormal]</strong></li>
                        <li><strong>[fontWeightLatoBold]</strong>&lt;text&gt;<strong>[/fontWeightLatoBold]</strong></li>
                    </ul>
                </div>';
        }
        
    }