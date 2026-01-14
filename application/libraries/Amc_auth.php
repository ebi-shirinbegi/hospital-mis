<?php  if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * @author: Aziz Matin
 * @filesource
 */
class Amc_auth {
    
    //private $is_logged_in = false;
    //check if it is logged in
    private $is_logged_in = 0;
    function is_logged_in()
    {
        $CI =& get_instance();

        // Check if session library is loaded
        if (!isset($CI->session)) {
            log_message('error', 'Amc_auth::is_logged_in() - Session library not loaded');
            show_error('Session management error. Please contact administrator.', 500);
            return false;
        }

        // Get session data with error handling
        try {
            $is_logged_in = $CI->session->userdata('is_logged_in');
        } catch (Exception $e) {
            log_message('error', 'Amc_auth::is_logged_in() - Session error: ' . $e->getMessage());
            redirect('auth/home/login');
            return false;
        }

        //echo "<pre>";print_r($is_logged_in);exit;
        if (!isset($is_logged_in) || $is_logged_in != true) {
            redirect('auth/home/login');
            return false;
        }

        return true;
    }
    
    //logout function
    function logout()
    {
        $CI =& get_instance();

        // Check if session library is loaded
        if (!isset($CI->session)) {
            log_message('error', 'Amc_auth::logout() - Session library not loaded');
            redirect('auth/home/login');
            return false;
        }

        try {
            // Get all user session data
            $user_data = $CI->session->all_userdata();

            if (is_array($user_data) && !empty($user_data)) {
                // Unset user-specific session data
                foreach ($user_data as $key => $value) {
                    if ($key != 'session_id' && $key != 'ip_address' && $key != 'user_agent' && $key != 'last_activity') {
                        $CI->session->unset_userdata($key);
                    }
                }
            }

            // Destroy the session
            $CI->session->sess_destroy();
            log_message('info', 'User logged out successfully');
        } catch (Exception $e) {
            log_message('error', 'Amc_auth::logout() - Error during logout: ' . $e->getMessage());
            // Continue to redirect even if session destruction fails
        }

        redirect('auth/home/login');
    }
    
    /**
    * @desc check if I have the role
    */
    function check_myrole($section)
    {
        $CI =& get_instance();

        // Validate input parameter
        if (empty($section) || !is_string($section)) {
            log_message('error', 'Amc_auth::check_myrole() - Invalid section parameter provided');
            return FALSE;
        }

        // Check if session library is loaded
        if (!isset($CI->session)) {
            log_message('error', 'Amc_auth::check_myrole() - Session library not loaded');
            return FALSE;
        }

        try {
            $role_value = $CI->session->userdata($section);
            return ($role_value == 1) ? TRUE : FALSE;
        } catch (Exception $e) {
            log_message('error', 'Amc_auth::check_myrole() - Error checking role for section "' . $section . '": ' . $e->getMessage());
            return FALSE;
        }
    }
    
    /**
    * @desc next_visit
    */
    function todayVisit()
    {
        $CI =& get_instance();

        try {
            // Load the model
            $CI->load->model(array('next_visit/next_model'));

            // Check if model was loaded successfully
            if (!isset($CI->next_model)) {
                log_message('error', 'Amc_auth::todayVisit() - Failed to load next_model');
                return false;
            }

            // Get today's visits
            $today_rec = $CI->next_model->todayVisits();

            if ($today_rec) {
                return $today_rec;
            } else {
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Amc_auth::todayVisit() - Error retrieving today\'s visits: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
    * @desc check if next visit is done
    */
    function isDone($p_id = 0)
    {
        $CI =& get_instance();

        // Validate input parameter
        if (!is_numeric($p_id) || $p_id < 0) {
            log_message('error', 'Amc_auth::isDone() - Invalid patient ID provided: ' . $p_id);
            return FALSE;
        }

        try {
            // Load the model
            $CI->load->model(array('next_visit/next_model'));

            // Check if model was loaded successfully
            if (!isset($CI->next_model)) {
                log_message('error', 'Amc_auth::isDone() - Failed to load next_model');
                return FALSE;
            }

            // Check if visit is done
            $today_rec = $CI->next_model->isDone($p_id);

            if ($today_rec) {
                return TRUE;
            } else {
                return FALSE;
            }
        } catch (Exception $e) {
            log_message('error', 'Amc_auth::isDone() - Error checking visit status for patient ID ' . $p_id . ': ' . $e->getMessage());
            return FALSE;
        }
    }

}
?>