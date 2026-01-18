<?php if (!defined('APPLICATION')) exit();

/**
 * Profile Picture Only Plugin Class
 * 
 * Restricts users to only changing their profile picture, not other profile fields.
 * 
 * @package ProfilePictureOnly
 * @version 1.0.0
 */

class ProfilePictureOnlyPlugin extends Gdn_Plugin {
    
    /**
     * Remove profile fields from the edit profile form
     */
    public function profileController_editMyAccountAfter_handler($sender) {
        // Hide profile form fields using CSS
        $sender->addDefinition('HideProfileFields', true);
        echo '<style>
            /* Hide email field */
            #Form_Email,
            label[for="Form_Email"],
            .js-email-field,
            
            /* Hide username/name field */
            #Form_Name,
            label[for="Form_Name"],
            .js-name-field,
            
            /* Hide other common fields but keep photo upload */
            #Form_About,
            label[for="Form_About"],
            #Form_Location,
            label[for="Form_Location"],
            #Form_Gender,
            label[for="Form_Gender"] {
                display: none !important;
            }
            
            /* Keep photo upload visible */
            .PhotoUpload,
            .js-photo-upload,
            input[type="file"][name*="Photo"],
            label[for*="Photo"] {
                display: block !important;
            }
        </style>';
    }
    
    /**
     * Prevent profile data changes on form submission
     */
    public function profileController_beforeEdit_handler($sender) {
        // Get the current user
        $session = Gdn::session();
        $userID = $session->UserID;
        
        // Get original user data
        $userModel = new UserModel();
        $originalUser = $userModel->getID($userID, DATASET_TYPE_ARRAY);
        
        // Store original values to restore them
        $sender->setData('OriginalUserData', $originalUser);
    }
    
    /**
     * Restore protected fields after save attempt
     */
    public function userModel_afterSave_handler($sender, $args) {
        $userID = val('UserID', $args);
        $session = Gdn::session();
        
        // Only apply to non-admin users editing their own profile
        if ($userID != $session->UserID || $session->checkPermission('Garden.Settings.Manage')) {
            return;
        }
        
        $userModel = new UserModel();
        $originalData = Gdn::controller()->data('OriginalUserData');
        
        if ($originalData) {
            // Restore protected fields
            $protectedFields = [
                'Name' => $originalData['Name'],
                'Email' => $originalData['Email'],
                'About' => val('About', $originalData),
                'Location' => val('Location', $originalData),
                'Gender' => val('Gender', $originalData)
            ];
            
            // Update user with original protected fields
            $userModel->setField($userID, $protectedFields);
        }
    }
    
    /**
     * Add notification to inform users about restrictions
     */
    public function profileController_render_before($sender) {
        if ($sender->RequestMethod == 'edit') {
            $sender->informMessage(
                'You can only update your profile picture. Other profile fields cannot be changed.',
                'Dismissable'
            );
        }
    }
    
    /**
     * Setup method
     */
    public function setup() {
        // No database changes needed
    }
}