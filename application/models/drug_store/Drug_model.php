<?php
/**
*@author: Aziz Matin
*@created Date: 20-Feb-2019
**/
defined('BASEPATH') OR exit('No direct script access allowed');
class Drug_model extends CI_Model {
    //construct function
    function __construct()
    {
        parent::__construct();
    }

    //insert and update function
    function update($table = "",$urn = 0, $data = array(), $user_id = 0, $action = "INSERT")
    {
        // Validate input parameters
        if (empty($table)) {
            log_message('error', 'Drug_model::update() - Table name is empty');
            return FALSE;
        }

        // Sanitize table name to prevent SQL injection
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) {
            log_message('error', 'Drug_model::update() - Invalid table name format: ' . $table);
            return FALSE;
        }

        if (!is_numeric($urn) || $urn < 0) {
            log_message('error', 'Drug_model::update() - Invalid URN: ' . $urn);
            return FALSE;
        }

        if (!is_array($data) || empty($data)) {
            log_message('error', 'Drug_model::update() - Data is not an array or is empty');
            return FALSE;
        }

        if (!in_array($action, array("INSERT", "UPDATE"))) {
            log_message('error', 'Drug_model::update() - Invalid action: ' . $action . '. Must be INSERT or UPDATE');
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
                    log_message('error', 'Drug_model::update() - Invalid user_id: ' . $user_id);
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
                log_message('error', 'Drug_model::update() - Transaction failed for table: ' . $table . ', URN: ' . $urn . ', Action: ' . $action);
                return FALSE;
            }

            log_message('info', 'Drug_model::update() - Successfully ' . strtolower($action) . 'ed record in table: ' . $table . ', URN: ' . $urn);
            return TRUE;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Drug_model::update() - Database error: ' . $e->getMessage() . ' | Table: ' . $table . ', URN: ' . $urn);
            return FALSE;
        }
    }
    
    //get all records
    function getAllrecordsxxx($per_page = 0, $ofset = 0)
    {
        // Validate input parameters
        if (!is_numeric($per_page) || !is_numeric($ofset) || $per_page < 0 || $ofset < 0) {
            log_message('error', 'Drug_model::getAllrecordsxxx() - Invalid pagination parameters: per_page=' . $per_page . ', offset=' . $ofset);
            return false;
        }

        try {
            $this->db->select('*');
            $this->db->from('available_drugs');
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
            log_message('error', 'Drug_model::getAllrecordsxxx() - Database error: ' . $e->getMessage());
            return false;
        }
    }
    
    //get all records
    function getAllrecords($offset=0,$limit=0,$isTotal=FALSE)
    {
        // Validate input parameters
        if (!is_numeric($offset) || $offset < 0) {
            log_message('error', 'Drug_model::getAllrecords() - Invalid offset: ' . $offset);
            return FALSE;
        }

        if (!is_numeric($limit) || $limit < 0) {
            log_message('error', 'Drug_model::getAllrecords() - Invalid limit: ' . $limit);
            return FALSE;
        }

        if (!is_bool($isTotal)) {
            log_message('error', 'Drug_model::getAllrecords() - Invalid isTotal parameter');
            return FALSE;
        }

        try {
            $allSql = "1";
            if (!$isTotal) {
                $this->db->select('t1.*');
            }

            $this->db->from('available_drugs AS t1');

            if (!$isTotal) {
                $this->db->limit($limit, $offset);

                //order the records
                $this->db->order_by("t1.registerdate", "DESC");

                $query = $this->db->get();
                //echo "<pre/>".$this->db->last_query(); exit;

                if ($query->num_rows() > 0) {
                    return $query;
                } else {
                    return FALSE;
                }
            } else {
                return $this->db->count_all_results();
            }
        } catch (Exception $e) {
            log_message('error', 'Drug_model::getAllrecords() - Database error: ' . $e->getMessage());
            return FALSE;
        }
    }
    
    //get view records
    function getViewRecords($urn = 0)
    {
        // Validate URN parameter
        if (!is_numeric($urn) || $urn <= 0) {
            log_message('error', 'Drug_model::getViewRecords() - Invalid URN: ' . $urn);
            return false;
        }

        try {
            $this->db->select('*');
            $this->db->from('available_drugs');
            $this->db->where('urn', $urn);
            $query = $this->db->get();

            if ($query && $query->num_rows() > 0) {
                return $query->result();
            } else {
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Drug_model::getViewRecords() - Database error for URN ' . $urn . ': ' . $e->getMessage());
            return false;
        }
    }
    
    /**
    * @desc This function's usage is to search emergency call report
    */
    function search_records($offset=0,$limit=0,$isTotal=FALSE)
    {
        $allSql             = "1";
        //check for register date
        $allSql .= " AND ".searchdate
        (
            $this->input->post('fday'),
            $this->input->post('fmonth'),
            $this->input->post('fyear'),
            $this->input->post('tday'),
            $this->input->post('tmonth'),
            $this->input->post('tyear'),
            'date_format(t1.registerdate,"%Y-%m-%d")',
            'dr'
        );
        if(!$isTotal)
        {
            $this->db->select
                            ('
                              t1.*
                            ');
        }
        $this->db->from('
          available_drugs   AS  t1
        ');
        $this->db->where($allSql,null,false);
        
        // name
        if($this->input->post('drugs') != '' && $this->input->post('drugs') != 0)
        {
            $this->db->where('t1.urn',$this->input->post('drugs'));
        }
        //echo $this->input->post('drug_type');exit;
        // name
        if($this->input->post('drug_type') != '' && $this->input->post('drug_type') != '0')
        {
            $this->db->where('t1.type',$this->input->post('drug_type'));
        }
        // f_name
        if($this->input->post('buy_price') != '')
        {
            $this->db->where('t1.buy_price',$this->input->post('buy_price'));
        }
        if(!$isTotal)
        {
            $this->db->limit($limit, $offset);

            //order the records
            $this->db->order_by("t1.registerdate","DESC");
            $this->db->group_by("t1.urn");

            $query=$this->db->get();
            //echo "<pre/>".$this->db->last_query(); exit;

            if($query->num_rows() > 0)
            {
                return $query;
            }
            else
            {
                return FALSE;
            }
        }
        else
        {
            return $this->db->count_all_results();
        }
    }
    
    //get avialab drugs static
    function spentDrugsStatic()
    {
        $this->db->select('*');
        $this->db->from('available_drugs');
        $query = $this->db->group_by("type");  
        $query = $this->db->get();  
        if($query && $query->num_rows()>0){
            return $query->result();
        }  
        else{
            return false;
        }    
    }
    
}

 ?>