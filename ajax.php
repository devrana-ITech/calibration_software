<?php
ob_start();
date_default_timezone_set("Asia/Manila");

$action = $_GET['action'];
include 'admin_class.php';
$crud = new Action();
if($action == 'login'){
	$login = $crud->login();
	if($login)
		echo $login;
}
if($action == 'login2'){
	$login = $crud->login2();
	if($login)
		echo $login;
}
if($action == 'logout'){
	$logout = $crud->logout();
	if($logout)
		echo $logout;
}
if($action == 'logout2'){
	$logout = $crud->logout2();
	if($logout)
		echo $logout;
}

if($action == 'signup'){
	$save = $crud->signup();
	if($save)
		echo $save;
}
if($action == 'save_user'){
	$save = $crud->save_user();
	if($save)
		echo $save;
}
if($action == 'update_user'){
	$save = $crud->update_user();
	if($save)
		echo $save;
}
if($action == 'delete_user'){
	$save = $crud->delete_user();
	if($save)
		echo $save;
}


//reply
if($action == 'save_reply'){
	$save = $crud->save_reply();
	if($save)
		echo $save;
}
if($action == 'update_reply'){
	$save = $crud->update_reply();
	if($save)
		echo $save;
}
if($action == 'delete_reply'){
	$save = $crud->delete_reply();
	if($save)
		echo $save;
}
//end of reply

//settings
if($action == 'save_setting'){
	$save = $crud->save_setting();
	if($save)
		echo $save;
}
if($action == 'update_setting'){
	$save = $crud->update_setting();
	if($save)
		echo $save;
}
if($action == 'delete_setting'){
	$save = $crud->delete_setting();
	if($save)
		echo $save;
}


//save company
if($action == 'save_company'){
	$save = $crud->save_company();
	if($save)
		echo $save;
}
if($action == 'update_company'){
	$save = $crud->update_company();
	if($save)
		echo $save;
}
if($action == 'delete_company'){
	$save = $crud->delete_company();
	if($save)
		echo $save;
}
//end of company

//save element
if($action == 'save_element1'){
	$save = $crud->save_element1();
	if($save)
		echo $save;
}
if($action == 'save_element'){
	$save = $crud->save_element();
	if($save)
		echo $save;
}
if($action == 'update_element'){
	$save = $crud->update_element();
	if($save)
		echo $save;
}
if($action == 'delete_element'){
	$save = $crud->delete_element();
	if($save)
		echo $save;
}
//end of element

//save worksheet Formula
if($action == 'save_wf'){
	$save = $crud->save_wf();
	if($save)
		echo $save;
}
if($action == 'update_wf'){
	$save = $crud->update_wf();
	if($save)
		echo $save;
}
if($action == 'delete_wf'){
	$save = $crud->delete_wf();
	if($save)
		echo $save;
}
//end of worksheet Formula

//save CRM
if($action == 'save_crm'){
	$save = $crud->save_crm();
	if($save)
		echo $save;
}
if($action == 'update_crm'){
	$save = $crud->update_crm();
	if($save)
		echo $save;
}
if($action == 'delete_crm'){
	$save = $crud->delete_crm();
	if($save)
		echo $save;
}
//end of CRM



//save approval
if($action == 'save_approval'){
	$save = $crud->save_approval();
	if($save)
		echo $save;
}
//end of save approval

//save transfer_technician
if($action == 'save_transfer_technician'){
	$save = $crud->save_transfer_technician();
	if($save)
		echo $save;
}
//end of save transfer_technician

//save customer
if($action == 'save_customer'){
	$save = $crud->save_customer();
	if($save)
		echo $save;
}
if($action == 'update_customer'){
	$save = $crud->update_customer();
	if($save)
		echo $save;
}
if($action == 'delete_customer'){
	$save = $crud->delete_customer();
	if($save)
		echo $save;
}
//end of customer

//save Report Template
if($action == 'save_rt'){
	$save = $crud->save_rt();
	if($save)
		echo $save;
}
if($action == 'update_rt'){
	$save = $crud->update_rt();
	if($save)
		echo $save;
}
if($action == 'delete_rt'){
	$save = $crud->delete_rt();
	if($save)
		echo $save;
}
//end of Report Template

//save Work Order Child
if($action == 'save_woc'){
	$save = $crud->save_woc();
	if($save)
		echo $save;
}
if($action == 'update_woc'){
	$save = $crud->update_woc();
	if($save)
		echo $save;
}
if($action == 'delete_woc'){
	$save = $crud->delete_woc();
	if($save)
		echo $save;
}
//end of Work Order Child

//save Work Order Child details from MST
if($action == 'save_woc_d'){
	$save = $crud->save_woc_d();
	if($save)
		echo $save;
}
if($action == 'update_woc_d'){
	$save = $crud->update_woc_d();
	if($save)
		echo $save;
}
if($action == 'delete_woc_d'){
	$save = $crud->delete_woc_d();
	if($save)
		echo $save;
}
//end of Work Order Child detail from MST


//save save_eq_detail
if($action == 'save_eq_detail'){
	$save = $crud->save_eq_detail();
	if($save)
		echo $save;
}
if($action == 'update_eq_detail'){
	$save = $crud->update_eq_detail();
	if($save)
		echo $save;
}
if($action == 'delete_eq_detail'){
	$save = $crud->delete_eq_detail();
	if($save)
		echo $save;
}
//end of save_eq_detail


//save save_eq_group
if($action == 'save_eq_gr'){
	$save = $crud->save_eq_gr();
	if($save)
		echo $save;
}
if($action == 'update_eq_gr'){
	$save = $crud->update_eq_gr();
	if($save)
		echo $save;
}
if($action == 'delete_eq_gr'){
	$save = $crud->delete_eq_gr();
	if($save)
		echo $save;
}
//end of save_eq_group

//save save_eq_Unit
if($action == 'save_equipment_unit'){
	$save = $crud->save_equipment_unit();
	if($save)
		echo $save;
}
if($action == 'update_equipment_unit'){
	$save = $crud->update_equipment_unit();
	if($save)
		echo $save;
}
if($action == 'delete_equipment_unit'){
	$save = $crud->delete_equipment_unit();
	if($save)
		echo $save;
}
//end of save_eq_Unit


//save Work Order MST
if($action == 'save_wom'){
	$save = $crud->save_wom();
	if($save)
		echo $save;
}
if($action == 'update_wom'){
	$save = $crud->update_wom();
	if($save)
		echo $save;
}
if($action == 'delete_wom'){
	$save = $crud->delete_wom();
	if($save)
		echo $save;
}
//end of Work Order MST

//save offer MST
if($action == 'save_offer'){
	$save = $crud->save_offer();
	if($save)
		echo $save;
}
if($action == 'update_offer'){
	$save = $crud->update_offer();
	if($save)
		echo $save;
}
if($action == 'delete_offer'){
	$save = $crud->delete_offer();
	if($save)
		echo $save;
}
//end of offer MST

//save offer Chd
if($action == 'save_offer_chd'){
	$save = $crud->save_offer_chd();
	if($save)
		echo $save;
}
if($action == 'update_offer_chd'){
	$save = $crud->update_offer_chd();
	if($save)
		echo $save;
}
if($action == 'delete_offer_chd'){
	$save = $crud->delete_offer_chd();
	if($save)
		echo $save;
}
//end of offer Chd


//save Equipment
if($action == 'save_eq'){
	$save = $crud->save_eq();
	if($save)
		echo $save;
}
if($action == 'update_eq'){
	$save = $crud->update_eq();
	if($save)
		echo $save;
}
if($action == 'delete_equipment'){
	$save = $crud->delete_equipment();
	if($save)
		echo $save;
}
//end of Equipment

//save Equipment AUTO --03/08/2024
if($action == 'save_eq_auto'){
	$save = $crud->save_eq_auto();
	if($save)
		echo $save;
}
if($action == 'update_eq_auto'){
	$save = $crud->update_eq_auto();
	if($save)
		echo $save;
}
if($action == 'delete_equipment_auto'){
	$save = $crud->delete_equipment_auto();
	if($save)
		echo $save;
}
//end of Equipment AUTO

//save industry
if($action == 'save_industry'){
	$save = $crud->save_industry();
	if($save)
		echo $save;
}
if($action == 'update_industry'){
	$save = $crud->update_industry();
	if($save)
		echo $save;
}
if($action == 'delete_industry'){
	$save = $crud->delete_industry();
	if($save)
		echo $save;
}
//end of industry


//save Standard Calibration Info
if($action == 'save_std_cal_info'){
	$save = $crud->save_std_cal_info();
	if($save)
		echo $save;
}
if($action == 'update_std_cal_info'){
	$save = $crud->update_std_cal_info();
	if($save)
		echo $save;
}
if($action == 'delete_std_cal_info'){
	$save = $crud->delete_std_cal_info();
	if($save)
		echo $save;
}
//end of Standard Calibration Info

//save Work Sheet
if($action == 'save_ws'){
	$save = $crud->save_ws();
	if($save)
		echo $save;
}
if($action == 'update_ws'){
	$save = $crud->update_ws();
	if($save)
		echo $save;
}
if($action == 'delete_ws'){
	$save = $crud->delete_ws();
	if($save)
		echo $save;
}
//end of Work Sheet

//save service
if($action == 'save_service'){
	$save = $crud->save_service();
	if($save)
		echo $save;
}
if($action == 'update_service'){
	$save = $crud->update_service();
	if($save)
		echo $save;
}
if($action == 'delete_service'){
	$save = $crud->delete_service();
	if($save)
		echo $save;
}
//end of service

//save service equipment
if($action == 'save_service_eq'){
	$save = $crud->save_service_eq();
	if($save)
		echo $save;
}
if($action == 'update_service_eq'){
	$save = $crud->update_service_eq();
	if($save)
		echo $save;
}
if($action == 'delete_service_eq'){
	$save = $crud->delete_service_eq();
	if($save)
		echo $save;
}

if($action == 'delete_equipment_eq'){
	$save = $crud->delete_equipment_eq();
	if($save)
		echo $save;
}
//end of service service equipment


//save role
if($action == 'save_role'){
	$save = $crud->save_role();
	if($save)
		echo $save;
}
if($action == 'update_role'){
	$save = $crud->update_role();
	if($save)
		echo $save;
}
if($action == 'delete_role'){
	$save = $crud->delete_role();
	if($save)
		echo $save;
}
//end of role

//save banner
if($action == 'save_banner'){
	$save = $crud->save_banner();
	if($save)
		echo $save;
}
if($action == 'update_banner'){
	$save = $crud->update_banner();
	if($save)
		echo $save;
}
if($action == 'delete_banner'){
	$save = $crud->delete_banner();
	if($save)
		echo $save;
}
//end of banner

//save news
if($action == 'save_news'){
	$save = $crud->save_news();
	if($save)
		echo $save;
}
if($action == 'update_news'){
	$save = $crud->update_news();
	if($save)
		echo $save;
}
if($action == 'delete_news'){
	$save = $crud->delete_news();
	if($save)
		echo $save;
}
//end of news
//save video
if($action == 'save_video'){
	$save = $crud->save_video();
	if($save)
		echo $save;
}
if($action == 'update_video'){
	$save = $crud->update_video();
	if($save)
		echo $save;
}
if($action == 'delete_video'){
	$save = $crud->delete_video();
	if($save)
		echo $save;
}
//end of video
//save date
if($action == 'save_date'){
	$save = $crud->save_date();
	if($save)
		echo $save;
}
if($action == 'update_date'){
	$save = $crud->update_date();
	if($save)
		echo $save;
}
if($action == 'delete_date'){
	$save = $crud->delete_date();
	if($save)
		echo $save;
}
//end of ad

//save bottom_ad
if($action == 'save_bottom_ad'){
	$save = $crud->save_bottom_ad();
	if($save)
		echo $save;
}
if($action == 'update_bottom_ad'){
	$save = $crud->update_bottom_ad();
	if($save)
		echo $save;
}
if($action == 'delete_bottom_ad'){
	$save = $crud->delete_bottom_ad();
	if($save)
		echo $save;
}
//end of bottom_ad

//save brand
if($action == 'save_brand'){
	$save = $crud->save_brand();
	if($save)
		echo $save;
}
if($action == 'update_brand'){
	$save = $crud->update_brand();
	if($save)
		echo $save;
}
if($action == 'delete_brand'){
	$save = $crud->delete_brand();
	if($save)
		echo $save;
}
//end of brand

//save tag
if($action == 'save_tag'){
	$save = $crud->save_tag();
	if($save)
		echo $save;
}
if($action == 'update_tag'){
	$save = $crud->update_tag();
	if($save)
		echo $save;
}
if($action == 'delete_tag'){
	$save = $crud->delete_tag();
	if($save)
		echo $save;
}
//end of cat
//save cat
if($action == 'save_cat'){
	$save = $crud->save_cat();
	if($save)
		echo $save;
}
if($action == 'update_cat'){
	$save = $crud->update_cat();
	if($save)
		echo $save;
}
if($action == 'delete_cat'){
	$save = $crud->delete_cat();
	if($save)
		echo $save;
}
//end of cat
//save subcat
if($action == 'save_subcat'){
	$save = $crud->save_subcat();
	if($save)
		echo $save;
}
if($action == 'update_subcat'){
	$save = $crud->update_subcat();
	if($save)
		echo $save;
}
if($action == 'delete_subcat'){
	$save = $crud->delete_subcat();
	if($save)
		echo $save;
}
//end of subcat

//save item
if($action == 'save_item'){
	$save = $crud->save_item();
	if($save)
		echo $save;
}
if($action == 'update_item'){
	$save = $crud->update_item();
	if($save)
		echo $save;
}
if($action == 'delete_item'){
	$save = $crud->delete_item();
	if($save)
		echo $save;
}
//end of item

//save Department
if($action == 'save_dept'){
	$save = $crud->save_dept();
	if($save)
		echo $save;
}
if($action == 'update_dept'){
	$save = $crud->update_dept();
	if($save)
		echo $save;
}
if($action == 'delete_dept'){
	$save = $crud->delete_dept();
	if($save)
		echo $save;
}
//end of Department

//save Branch
if($action == 'save_branch'){
	$save = $crud->save_branch();
	if($save)
		echo $save;
}
if($action == 'update_branch'){
	$save = $crud->update_branch();
	if($save)
		echo $save;
}
if($action == 'delete_branch'){
	$save = $crud->delete_branch();
	if($save)
		echo $save;
}
//end of Branch

//first task image//
if($action == 'save_first_task_image'){
	$save = $crud->save_first_task_image();
	if($save)
		echo $save;
}

if($action == 'update_first_task_image'){
	$save = $crud->update_first_task_image();
	if($save)
		echo $save;
}
if($action == 'delete_first_task_image'){
	$save = $crud->delete_first_task_image();
	if($save)
		echo $save;
}
//End of First task Image//
if($action == 'save_first_task'){
	$save = $crud->save_first_task();
	if($save)
		echo $save;
}


// raw_data
if($action == 'save_raw_data'){
	$save = $crud->save_raw_data();
	if($save)
		echo $save;
}
if($action == 'update_raw_data'){
	$save = $crud->update_raw_data();
	if($save)
		echo $save;
}
if($action == 'delete_raw_data'){
	$save = $crud->delete_raw_data();
	if($save)
		echo $save;
}
//raw_data end 

// project by john
if($action == 'save_project'){
	$save = $crud->save_project();
	if($save)
		echo $save;
}
if($action == 'update_project'){
	$save = $crud->update_project();
	if($save)
		echo $save;
}
if($action == 'delete_project'){
	$save = $crud->delete_project();
	if($save)
		echo $save;
}
//project end by john

// account head
if($action == 'save_account_head'){
	$save = $crud->save_account_head();
	if($save)
		echo $save;
}
if($action == 'update_account_head'){
	$save = $crud->update_account_head();
	if($save)
		echo $save;
}
if($action == 'delete_account_head'){
	$save = $crud->delete_account_head();
	if($save)
		echo $save;
}
// end account head

// Expense
if($action == 'save_exp'){
	$save = $crud->save_exp();
	if($save)
		echo $save;
}
if($action == 'update_exp'){
	$save = $crud->update_exp();
	if($save)
		echo $save;
}
if($action == 'delete_exp'){
	$save = $crud->delete_exp();
	if($save)
		echo $save;
}
// end expanse

if($action == 'save_first_task'){
	$save = $crud->save_first_task();
	if($save)
		echo $save;
}

if($action == 'distribution_task'){
	$save = $crud->distribution_task();
	if($save)
		echo $save;
}
if($action == 'delete_distribution_task'){
	$save = $crud->delete_distribution_task();
	if($save)
		echo $save;
}
//save check box
if($action == 'save_checkbox'){
	$save = $crud->save_checkbox();
	if($save)
		echo $save;
}
if($action == 'delete_checkbox'){
	$save = $crud->delete_checkbox();
	if($save)
		echo $save;
}
//end of save check box

if($action == 'save_task'){
	$save = $crud->save_task();
	if($save)
		echo $save;
}
if($action == 'delete_task'){
	$save = $crud->delete_task();
	if($save)
		echo $save;
}
if($action == 'save_progress'){
	$save = $crud->save_progress();
	if($save)
		echo $save;
}
if($action == 'delete_progress'){
	$save = $crud->delete_progress();
	if($save)
		echo $save;
}
if($action == 'get_report'){
	$get = $crud->get_report();
	if($get)
		echo $get;
}
ob_end_flush();
?>
