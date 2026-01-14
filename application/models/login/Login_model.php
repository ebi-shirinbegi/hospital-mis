<?php
/**
*@author: Aziz Matin
*@created Date: 20-Feb-2019
**/
defined('BASEPATH') OR exit('No direct script access allowed');
class Login_model extends CI_Model {
    
    //construct
    function __construct()
    {
        parent::__construct();
    }

    //get urn
    function getURN($table = '',$field = '')
    {
        // Validate input parameters to prevent SQL injection
        if (empty($table) || empty($field)) {
            log_message('error', 'Login_model::getURN() - Invalid parameters: table or field is empty');
            return false;
        }

        // Sanitize table and field names (only allow alphanumeric and underscore)
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table) || !preg_match('/^[a-zA-Z0-9_]+$/', $field)) {
            log_message('error', 'Login_model::getURN() - Invalid table or field name format. Table: ' . $table . ', Field: ' . $field);
            return false;
        }

        try {
            // Use query builder instead of raw query for better security
            $this->db->select($field);
            $this->db->from($table);
            $this->db->order_by('id', 'DESC');
            $this->db->limit(1);
            $result = $this->db->get();

            //echo $this->db->last_query();exit;
            if ($result && $result->num_rows() > 0) {
                $row = $result->row();
                if (isset($row->$field) && is_numeric($row->$field)) {
                    return $row->$field + 1;
                } else {
                    log_message('error', 'Login_model::getURN() - Field value is not numeric');
                    return 1000001;
                }
            } else {
                return 1000001;
            }
        } catch (Exception $e) {
            log_message('error', 'Login_model::getURN() - Database error: ' . $e->getMessage());
            return false;
        }
    }
    
    //get teeth records
    function getAllrecords($per_page = 0, $ofset = 0)
    {
        // Validate input parameters
        if (!is_numeric($per_page) || !is_numeric($ofset) || $per_page < 0 || $ofset < 0) {
            log_message('error', 'Login_model::getAllrecords() - Invalid pagination parameters: per_page=' . $per_page . ', offset=' . $ofset);
            return false;
        }

        try {
            $this->db->select('*');
            $this->db->from('users');
            if ($per_page != 0) {
                $this->db->limit($per_page, $ofset);
            }
            $this->db->order_by('id', 'DESC');
            $query = $this->db->get();

            if ($query && $query->num_rows() > 0) {
                return $query->result();
            } else {
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Login_model::getAllrecords() - Database error: ' . $e->getMessage());
            return false;
        }
    }
    
    //insert and update function
    function update($table = "",$urn = 0, $data = array(), $user_id = 0, $action = "INSERT")
    {
        // Validate input parameters
        if (empty($table)) {
            log_message('error', 'Login_model::update() - Table name is empty');
            return FALSE;
        }

        // Sanitize table name to prevent SQL injection
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) {
            log_message('error', 'Login_model::update() - Invalid table name format: ' . $table);
            return FALSE;
        }

        if (!is_numeric($urn) || $urn < 0) {
            log_message('error', 'Login_model::update() - Invalid URN: ' . $urn);
            return FALSE;
        }

        if (!is_array($data) || empty($data)) {
            log_message('error', 'Login_model::update() - Data is not an array or is empty');
            return FALSE;
        }

        if (!in_array($action, array("INSERT", "UPDATE"))) {
            log_message('error', 'Login_model::update() - Invalid action: ' . $action . '. Must be INSERT or UPDATE');
            return FALSE;
        }

        try {
            $table_urn = array('urn' => $urn);
            $data = array_merge($data, $table_urn);
            //echo "<pre>";print_r($data);exit;
            $this->db->trans_start();

            $log_data = array();
            if ($user_id != 0) {
                // Validate user_id
                if (!is_numeric($user_id) || $user_id < 0) {
                    log_message('error', 'Login_model::update() - Invalid user_id: ' . $user_id);
                    $this->db->trans_rollback();
                    return FALSE;
                }

                $log = array(
                    'urn' => $urn,
                    'user_id' => $user_id,
                    'logid' => $urn,
                    'action' => $action,
                    'logdate' => date('Y-m-d H:i:s'),
                    'logip' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '0.0.0.0'
                );
            } else {
                $log = array();
            }

            $log_data = array_merge($data, $log);

            if ($action == "UPDATE") {
                $this->db->where('urn', $urn);
                $this->db->update($table, $data);
            } elseif ($action == "INSERT") {
                $this->db->insert($table, $data);
            }

            // Insert into log table
            $this->db->insert($table . '_log', $log_data);

            $this->db->trans_complete();

            // Check if transaction was successful
            if ($this->db->trans_status() === FALSE) {
                log_message('error', 'Login_model::update() - Transaction failed for table: ' . $table . ', URN: ' . $urn . ', Action: ' . $action);
                return FALSE;
            }

            log_message('info', 'Login_model::update() - Successfully ' . strtolower($action) . 'ed record in table: ' . $table . ', URN: ' . $urn);
            return TRUE;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Login_model::update() - Database error: ' . $e->getMessage() . ' | Table: ' . $table . ', URN: ' . $urn);
            return FALSE;
        }
    }
    
    //get view records
    function getViewRecords($urn = 0)
    {
        // Validate URN parameter
        if (!is_numeric($urn) || $urn <= 0) {
            log_message('error', 'Login_model::getViewRecords() - Invalid URN: ' . $urn);
            return false;
        }

        try {
            $this->db->select('*');
            $this->db->from('users');
            $this->db->where('urn', $urn);
            $query = $this->db->get();

            if ($query && $query->num_rows() > 0) {
                return $query->result();
            } else {
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Login_model::getViewRecords() - Database error for URN ' . $urn . ': ' . $e->getMessage());
            return false;
        }
    }
    
    //authenticate function for login
    function authenticate($username='',$password=0)
    {
        // Validate input parameters
        if (empty($username)) {
            log_message('error', 'Login_model::authenticate() - Username is empty');
            return false;
        }

        if (empty($password)) {
            log_message('error', 'Login_model::authenticate() - Password is empty');
            return false;
        }

        // Sanitize username to prevent SQL injection (though query builder handles this)
        $username = trim($username);
        if (strlen($username) > 100) {
            log_message('error', 'Login_model::authenticate() - Username exceeds maximum length');
            return false;
        }

        try {
            $this->db->select('*');
            $this->db->from('users');
            $this->db->where('username', $username);
            $this->db->where('password', $password);
            $this->db->limit(1); // Security: Limit to 1 result
            $query = $this->db->get();
            //echo $this->db->last_query();exit;
            //echo "<pre>";print_r($query);exit;

            if ($query && $query->num_rows() == 1) {
                log_message('info', 'Login_model::authenticate() - User authenticated: ' . $username);
                return $query->result();
            } else {
                log_message('warning', 'Login_model::authenticate() - Authentication failed for username: ' . $username);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Login_model::authenticate() - Database error during authentication: ' . $e->getMessage());
            return false;
        }
    }
    
    //checkIfTaken function
    function checkIfTaken($username = "")
    {
        // Validate input parameter
        if (empty($username)) {
            log_message('error', 'Login_model::checkIfTaken() - Username is empty');
            return false;
        }

        // Sanitize username
        $username = trim($username);
        if (strlen($username) > 100) {
            log_message('error', 'Login_model::checkIfTaken() - Username exceeds maximum length');
            return false;
        }

        try {
            $this->db->select('*');
            $this->db->from('users');
            $this->db->where("username", $username);
            $q = $this->db->get();

            if ($q && $q->num_rows() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Login_model::checkIfTaken() - Database error checking username: ' . $e->getMessage());
            return false;
        }
    }
    
    //get pass by urn
    function getPassByUrn($urn = 0)
    {
        // Validate URN parameter
        if (!is_numeric($urn) || $urn <= 0) {
            log_message('error', 'Login_model::getPassByUrn() - Invalid URN: ' . $urn);
            return false;
        }

        try {
            $this->db->select('*');
            $this->db->from('users');
            $this->db->where('urn', $urn);
            $query = $this->db->get();

            if ($query && $query->num_rows() > 0) {
                return $query->result();
            } else {
                log_message('warning', 'Login_model::getPassByUrn() - No user found for URN: ' . $urn);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Login_model::getPassByUrn() - Database error for URN ' . $urn . ': ' . $e->getMessage());
            return false;
        }
    }
}