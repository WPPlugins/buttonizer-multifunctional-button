<?php

/*
This program is free software; you can redistribute it and/or
modify it under the terms of the GNU General Public License
as published by the Free Software Foundation; either version 2
of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, write to the Free Software
Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301, USA.

Copyright 2017 Buttonizer
*/
namespace Buttonizer\Admin;

# No script kiddies
defined( 'ABSPATH' ) or die( 'No script kiddies please!' );
class General
{
    private  $aSavedData = array() ;
    private  $aSubCatagories = array() ;
    private  $aSubPages = array() ;
    private  $aFontAwesome = array() ;
    private  $oIconManager = array() ;
    private  $bHasProFeature = false ;
    public function __construct( $aFontAwesome, $oIconManager )
    {
        $this->aFontAwesome = $aFontAwesome;
        $this->oIconManager = $oIconManager;
        $this->loadData();
        $this->registerStylingSettings();
        $this->registerAdvancedSettings();
        $this->registerSocialSettings();
        $this->registerOther();
        $this->generatePage();
    }
    
    private function loadData()
    {
        $this->aSavedData = (array) get_option( 'buttonizer_general_settings' );
    }
    
    private function generatePage()
    {
        $sTabs = '';
        $sTabsContent = '';
        $bFirstTab = true;
        // Get tabs
        foreach ( $this->aSubCatagories as $sKey => $sTitle ) {
            $sTabs .= '<a href="#tab_' . $sKey . '" onclick="javascript:buttonizer.tabNavigate(\'' . $sKey . '\')" id="tab_container_' . $sKey . '" class="nav-tab ' . (( $bFirstTab ? 'first nav-tab-active' : '' )) . '">' . $sTitle . '</a>';
            $sTabsContent .= '<div id="tab_container_' . $sKey . '" ' . (( !$bFirstTab ? 'style="display: none;"' : '' )) . ' class="tab-container">' . $this->aSubPages[$sKey] . '</div>';
            $bFirstTab = false;
        }
        echo  '<table class="vertical-tabs">
    <tr>
        <td class="tabs">' . $sTabs . '</td>
        <td class="tabsholder">' . $sTabsContent . '</td>
    </tr>
</table>' ;
    }
    
    /*
     * Register settings
     */
    public function registerStylingSettings()
    {
        $this->aSubCatagories['styling'] = 'Styling settings';
        $this->aSubPages['styling'] = '<table class="form-table"><tbody>';
        $this->aSubPages['styling'] .= $this->createFormField( 'Right', array( &$this, 'field_position_right' ) );
        $this->aSubPages['styling'] .= $this->createFormField( 'Bottom', array( &$this, 'field_position_bottom' ) );
        $this->aSubPages['styling'] .= $this->createFormField( 'Button animation', array( &$this, 'field_button_animation' ) );
        $this->aSubPages['styling'] .= $this->createFormField( 'Color button unpushed', array( &$this, 'field_button_unpushed' ) );
        $this->aSubPages['styling'] .= $this->createFormField( 'Color button pushed', array( &$this, 'field_button_pushed' ) );
        $this->aSubPages['styling'] .= $this->createFormField( 'Icon color', array( &$this, 'field_icon_color' ) );
        $this->aSubPages['styling'] .= $this->createFormField( 'Main icon<br /><br /><small>Used only when more then one button and there is a menu.</small>', array( &$this, 'field_icon_icon' ) );
        $this->aSubPages['styling'] .= '</tbody></table>';
    }
    
    public function registerAdvancedSettings()
    {
        $this->aSubCatagories['advanced'] = 'Advanced settings';
        $this->aSubPages['advanced'] = '<table class="form-table"><tbody>';
        $this->aSubPages['advanced'] .= $this->createFormField( '
            <span class="info-class">
                <i class="fa fa-info-circle"></i>
                <span>If you have your Google Analytics tracking code already installed you can ignore this setting. If you want to be sure that your buttons are tracked in your Google Analytics account? Then go to your Google Analytics account > Click on Real Time > Events and open your website in another tab. Click on a Buttonizer button and check if you see that the click gets tracked in Google Analytics. If this doesn\'t happen than go to your google Analytics settings page > Click on tracking code and copy your tracking-ID. It should look like this (UA-00000000-0)
                </span>
            </span>
            Google Analytics', array( &$this, 'field_analytics_code' ) );
        // Show on scroll
        $this->aSubPages['advanced'] .= $this->createFormField( '
            <span class="info-class">
                <i class="fa fa-info-circle"></i>
                <span>
                    When selected, the buttons will be shown after the user has scrolled a percentage of the page.
                </span>
            </span>
            Show on scroll?', array( &$this, 'field_show_on_scroll' ) );
        $this->aSubPages['advanced'] .= $this->createFormField( '
            <span class="info-class">
                <i class="fa fa-info-circle"></i>
                <span>
                    Enter a percentage, starting from 0, up to 100.
                </span>
            </span>
            % from top to show:', array( &$this, 'field_procent_to_scroll' ) );
        // Show after timeout
        $this->aSubPages['advanced'] .= $this->createFormField( '
            <span class="info-class">
                <i class="fa fa-info-circle"></i>
                <span>
                    When selected, the buttons will be shown when the user browsers more than the given seconds. So when you say: Show after 20<i>000</i>ms, the button shows after the user browsed on the website for 20 seconds.
                </span>
            </span>
            Show after timeout?', array( &$this, 'field_show_on_timeout' ) );
        $this->aSubPages['advanced'] .= $this->createFormField( '
            <span class="info-class">
                <i class="fa fa-info-circle"></i>
                <span>
                    Enter the miliseconds from when the buttons must get shown to the user.<br />
                    <br />
                    1 second = 1000 miliseconds<br />
                    10 seconds = 10000 miliseconds<br />
                    1 minute = 60000 miliseconds<br />
                </span>
            </span>
            Milliseconds: ', array( &$this, 'field_time_to_timeout' ) );
        // Exit intent
        $this->aSubPages['advanced'] .= $this->createFormField( '
            <span class="info-class">
                <i class="fa fa-info-circle"></i>
                <span>
                    When selected, the buttons will open with a effect when your guest/user tries to escape from your website. The user gets attracted from your buttons.
                </span>
            </span>
            Exit intent', array( &$this, 'field_exit_intent' ) );
        $this->aSubPages['advanced'] .= $this->createFormField( '
            <span class="info-class">
                <i class="fa fa-info-circle"></i>
                <span>
                    When the exit intent activates, there will be shown some text next to the head-button. You can edit that here.<br />
                    <br />
                    When empty, no message will be shown.
                </span>
            </span>
            Exit intent text', array( &$this, 'field_exit_intent_text' ) );
        $this->aSubPages['advanced'] .= '</tbody></table>';
        if ( !ButtonizerLicense()->is_not_paying() && !ButtonizerLicense()->is_plan( 'premium' ) ) {
            $this->aSubPages['advanced'] .= '<div class="buttonizer-pro-text"><i class="fa fa-lock"></i> You are missing the fun! When upgrading to <a href="admin.php?page=Buttonizer-pricing">Buttonizer Pro</a> you will get these features.</div>';
        }
    }
    
    public function registerSocialSettings()
    {
        $this->aSubCatagories['social'] = 'Social share settings';
        $this->aSubPages['social'] = '<table class="form-table"><tbody>';
        // Facebook share button
        $this->aSubPages['social'] .= $this->createFormField( 'Share on Facebook', array( &$this, 'field_share_facebook' ) );
        // Twitter share button
        $this->aSubPages['social'] .= $this->createFormField( 'Share on Twitter', array( &$this, 'field_share_twitter' ) );
        // LinkedIn share button
        $this->aSubPages['social'] .= $this->createFormField( 'Share on LinkedIn', array( &$this, 'field_share_linkedin' ) );
        $this->aSubPages['social'] .= '</tbody></table>';
    }
    
    public function registerOther()
    {
        $this->aSubCatagories['other'] = 'Other';
        $this->aSubPages['other'] = '<table class="form-table"><tbody>';
        $this->aSubPages['other'] .= '<tr><th scope="row">Reset Buttonizer</th><td><a href="?page=Buttonizer&tab=buttonizer_page_reset">More info</a></td></tr>';
        $this->aSubPages['other'] .= '</tbody></table>';
    }
    
    private function createFormField( $sLabel, $aFunction )
    {
        return '<tr><th scope="row">' . $sLabel . '</th><td>' . $aFunction() . '</td></tr>';
    }
    
    /*
     * Form
     */
    public function field_button_unpushed()
    {
        $button_unpushed = ( isset( $this->aSavedData['button_unpushed'] ) ? $this->aSavedData['button_unpushed'] : '#48A4DC' );
        return '<input type="text" name="buttonizer_general_settings[button_unpushed]" value="' . $button_unpushed . '" id="button_unpushed" data-default-color="#fffff" />';
    }
    
    public function field_button_pushed()
    {
        $button_pushed = ( isset( $this->aSavedData['button_pushed'] ) ? $this->aSavedData['button_pushed'] : '#1D9BDB' );
        return '<input type="text" name="buttonizer_general_settings[button_pushed]" value="' . $button_pushed . '" id="button_pushed" data-default-color="#fffff" />';
    }
    
    public function field_icon_color()
    {
        $icon_color = ( isset( $this->aSavedData['icon_color'] ) ? $this->aSavedData['icon_color'] : '#fffff' );
        return '<input type="text" name="buttonizer_general_settings[icon_color]" value="' . $icon_color . '" id="icon_color" data-default-color="#fffff" />';
    }
    
    public function field_icon_icon()
    {
        $p = $this->oIconManager->generator( array(
            'icon'            => ( isset( $this->aSavedData['icon_icon'] ) ? $this->aSavedData['icon_icon'] : '' ),
            'icon_fieldname'  => 'buttonizer_general_settings[icon_icon]',
            'image'           => ( isset( $this->aSavedData['custom_icon'] ) ? $this->aSavedData['custom_icon'] : '' ),
            'image_fieldname' => 'buttonizer_general_settings[custom_icon]',
        ) );
        return $p;
    }
    
    public function field_position_right()
    {
        $position_right = ( isset( $this->aSavedData['position_right'] ) ? $this->aSavedData['position_right'] : '5' );
        return '<input type="text" name="buttonizer_general_settings[position_right]" value="' . $position_right . '"/><small><i>%</i><br />Recommended 5% then it will position itself on the right corner</small>';
    }
    
    public function field_position_bottom()
    {
        $position_bottom = ( isset( $this->aSavedData['position_bottom'] ) ? $this->aSavedData['position_bottom'] : '5' );
        return '<input type="text" name="buttonizer_general_settings[position_bottom]" value="' . $position_bottom . '"/><small><i>%</i><br>Recommended 5% then it will position itself on the bottom corner</small>';
    }
    
    public function field_button_animation()
    {
        $button_animation = ( isset( $this->aSavedData['buttons_animation'] ) ? $this->aSavedData['buttons_animation'] : 'default' );
        return '
        <select name="buttonizer_general_settings[buttons_animation]" style="width: 100%; padding: 0 10px; height: 40px;">
            <option value="default" ' . (( $button_animation == 'default' ? 'selected' : '' )) . '>Default button animation (fade up)</option>
            <option value="circle" ' . (( $button_animation == 'circle' ? 'selected' : '' )) . '>Circle animation (arround button, right bottom corner)</option>
            <option value="fade-left-to-right" ' . (( $button_animation == 'fade-left-to-right' ? 'selected' : '' )) . '>Fade animation left to right</option>
        </select>';
    }
    
    /*
     * Advanced
     */
    public function field_analytics_code()
    {
        $google_analytics = ( isset( $this->aSavedData['google_analytics'] ) ? $this->aSavedData['google_analytics'] : '' );
        return '<input type="text" name="buttonizer_general_settings[google_analytics]" value="' . $google_analytics . '" placeholder="Only when not inserted yet" style="width: 250px;"/>';
    }
    
    public function field_show_on_scroll()
    {
        return '<input type="checkbox" class="buttonizer-click-to-pro" readonly /> <span class="buttonizer-pro-feature">PRO</span>';
    }
    
    public function field_procent_to_scroll()
    {
        return '<input type="text" value="0" class="buttonizer-click-to-pro" readonly /><small><i>%</i></small> <span class="buttonizer-pro-feature">PRO</span>';
    }
    
    public function field_show_on_timeout()
    {
        return '<input type="checkbox" class="buttonizer-click-to-pro" readonly /> <span class="buttonizer-pro-feature">PRO</span>';
    }
    
    public function field_time_to_timeout()
    {
        return '<input type="text" class="buttonizer-click-to-pro" readonly value="0" /><span class="buttonizer-pro-feature">PRO</span>';
    }
    
    // Exit intent
    public function field_exit_intent()
    {
        return '<input type="checkbox" class="buttonizer-click-to-pro" readonly /> <span class="buttonizer-pro-feature">PRO</span>';
    }
    
    public function field_exit_intent_text()
    {
        return '<input type="text" class="buttonizer-click-to-pro" readonly value="" /><span class="buttonizer-pro-feature">PRO</span>';
    }
    
    // Share page
    public function field_share_facebook()
    {
        $share_facebook = ( isset( $this->aSavedData['share_facebook'] ) ? $this->aSavedData['share_facebook'] : '' );
        $share_facebook_text = ( isset( $this->aSavedData['share_facebook_text'] ) ? $this->aSavedData['share_facebook_text'] : 'Share this on Facebook' );
        return '<input type="checkbox" name="buttonizer_general_settings[share_facebook]" value="1" ' . (( $share_facebook == '1' ? 'checked="checked"' : '' )) . ' /> <input type="text" name="buttonizer_general_settings[share_facebook_text]" value="' . $share_facebook_text . '" placeholder="Share this on Facebook" style="vertical-align: middle; margin-left: 10px;" />';
    }
    
    public function field_share_linkedin()
    {
        $share_linkedin = ( isset( $this->aSavedData['share_linkedin'] ) ? $this->aSavedData['share_linkedin'] : '' );
        $share_linkedin_text = ( isset( $this->aSavedData['share_linkedin_text'] ) ? $this->aSavedData['share_linkedin_text'] : 'Share this on LinkedIn' );
        return '<input type="checkbox" name="buttonizer_general_settings[share_linkedin]" value="1" ' . (( $share_linkedin == '1' ? 'checked="checked"' : '' )) . ' /> <input type="text" name="buttonizer_general_settings[share_linkedin_text]" value="' . $share_linkedin_text . '" placeholder="Share this on LinkedIn" style="vertical-align: middle; margin-left: 10px;" />';
    }
    
    public function field_share_twitter()
    {
        $share_twitter = ( isset( $this->aSavedData['share_twitter'] ) ? $this->aSavedData['share_twitter'] : '' );
        $share_twitter_text = ( isset( $this->aSavedData['share_twitter_text'] ) ? $this->aSavedData['share_twitter_text'] : 'Share this on Twitter' );
        return '<input type="checkbox" name="buttonizer_general_settings[share_twitter]" value="1" ' . (( $share_twitter == '1' ? 'checked="checked"' : '' )) . ' /> <input type="text" name="buttonizer_general_settings[share_twitter_text]" value="' . $share_twitter_text . '" placeholder="Share this on Twitter" style="vertical-align: middle; margin-left: 10px;" />';
    }

}