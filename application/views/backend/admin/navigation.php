    <!-- Left navbar-header -->
        <div class="navbar-default sidebar" role="navigation">
            <div class="sidebar-nav navbar-collapse slimscrollsidebar">
                <ul class="nav" id="side-menu">
                    <li class="sidebar-search hidden-sm hidden-md hidden-lg">
                        <div class="input-group custom-search-form">
                            <input type="text" class="form-control" placeholder="Search..."> <span class="input-group-btn">
                            <button class="btn btn-default" type="button"> <i class="fa fa-search"></i> </button>
                            </span> </div>
                    </li>
                    <li class="user-pro">
                        <?php
                            $key = $this->session->userdata('login_type') . '_id';
                            $face_file = 'uploads/' . $this->session->userdata('login_type') . '_image/' . $this->session->userdata($key) . '.jpg';
                            if (!file_exists($face_file)) { $face_file = 'uploads/default.jpg'; }
                        ?>
                        <a href="#" class="waves-effect"><img src="<?php echo base_url() . $face_file;?>" alt="user-img" class="img-circle"> <span class="hide-menu">
                        <?php
                            $account_type = $this->session->userdata('login_type');
                            $account_id   = $account_type.'_id';
                            $name = $this->crud_model->get_type_name_by_id($account_type , $this->session->userdata($account_id), 'name');
                            echo $name;
                        ?>
                        <span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="javascript:void(0)"><i class="ti-user"></i> My Profile</a></li>
                            <li><a href="javascript:void(0)"><i class="ti-email"></i> Inbox</a></li>
                            <li><a href="javascript:void(0)"><i class="ti-settings"></i> Account Setting</a></li>
                            <li><a href="<?php echo base_url();?>login/logout"><i class="fa fa-power-off"></i> Logout</a></li>
                        </ul>
                    </li>

                    <!-- Dashboard -->
                    <li><a href="<?php echo base_url();?>admin/dashboard" class="waves-effect"><i class="ti-dashboard p-r-10"></i> <span class="hide-menu">Dashboard</span></a></li>

                    <!-- Masters -->
                    <li><a href="javascript:void(0);" class="waves-effect"><i class="fa fa-database" data-icon="7"></i> <span class="hide-menu">Masters<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="<?php echo base_url();?>admin/religion">Religion</a></li>
                            <li><a href="<?php echo base_url();?>admin/category">Category</a></li>
                            <li><a href="<?php echo base_url();?>admin/caste">Caste</a></li>
                            <li><a href="<?php echo base_url();?>admin/mother_tongue">Mother Tongue</a></li>
                            <li><a href="<?php echo base_url();?>admin/previous_school">Previous School</a></li>
                        </ul>
                    </li>

                    <!-- Academics -->
                    <li><a href="javascript:void(0);" class="waves-effect"><i class="fa fa-mortar-board" data-icon="7"></i> <span class="hide-menu">Academics<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="<?php echo base_url();?>admin/new_enquiries">New Enquiries</a></li>
                            <li><a href="<?php echo base_url();?>admin/manage_events">Manage Events</a></li>
                            <li><a href="<?php echo base_url();?>admin/manage_documents">Manage Documents</a></li>
                        </ul>
                    </li>

                    <!-- Human Resource -->
                    <li><a href="javascript:void(0);" class="waves-effect"><i class="fa fa-users" data-icon="7"></i> <span class="hide-menu">Human Resource<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="<?php echo base_url();?>admin/department">Department</a></li>
                            <li><a href="<?php echo base_url();?>admin/staff_list">Staff List</a></li>
                            <li><a href="<?php echo base_url();?>admin/advance_salary">Advance Salary</a></li>
                            <li><a href="<?php echo base_url();?>admin/salary_payment">Salary Payment</a></li>
                            <li><a href="<?php echo base_url();?>admin/salary_statement">Salary Statement</a></li>
                        </ul>
                    </li>

                    <!-- Manage Students -->
                    <li><a href="javascript:void(0);" class="waves-effect"><i class="fa fa-graduation-cap" data-icon="7"></i> <span class="hide-menu">Manage Students<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="<?php echo base_url();?>admin/academy">Academy</a></li>
                            <li><a href="<?php echo base_url();?>admin/board">Board</a></li>
                            <li><a href="<?php echo base_url();?>admin/standard">Standard</a></li>
                            <li><a href="<?php echo base_url();?>admin/division">Division</a></li>
                            <li><a href="<?php echo base_url();?>admin/group">Group</a></li>
                            <li><a href="<?php echo base_url();?>admin/pending_admission">Pending Admission</a></li>
                            <li><a href="<?php echo base_url();?>admin/admission_form">Admission Form</a></li>
                            <li><a href="<?php echo base_url();?>admin/student_list">Student List</a></li>
                            <li><a href="<?php echo base_url();?>admin/promotion_history">Promotion History</a></li>
                        </ul>
                    </li>

                    <!-- Fee Collection -->
                    <li><a href="javascript:void(0);" class="waves-effect"><i class="fa fa-money" data-icon="7"></i> <span class="hide-menu">Fee Collection<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="<?php echo base_url();?>admin/fees_head">Fees Head</a></li>
                            <li><a href="<?php echo base_url();?>admin/fees_template">Fees Template</a></li>
                            <li><a href="<?php echo base_url();?>admin/create_invoice">Create Invoice</a></li>
                            <li><a href="<?php echo base_url();?>admin/manage_invoice">Manage Invoice</a></li>
                            <li><a href="<?php echo base_url();?>admin/manage_receipt">Manage Receipt</a></li>
                            <li><a href="<?php echo base_url();?>admin/fees_report">Fees Report</a></li>
                            <li><a href="<?php echo base_url();?>admin/fees_notice_report">Fees Notice Report</a></li>
                            <li><a href="<?php echo base_url();?>admin/fees_discount_report">Fees Discount Report</a></li>
                        </ul>
                    </li>

                    <!-- Accounts -->
                    <li><a href="javascript:void(0);" class="waves-effect"><i class="fa fa-book" data-icon="7"></i> <span class="hide-menu">Accounts<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="<?php echo base_url();?>admin/bank">Bank</a></li>
                            <li><a href="<?php echo base_url();?>admin/bank_account">Bank Account</a></li>
                            <li><a href="<?php echo base_url();?>admin/expense_category">Expense Category</a></li>
                            <li><a href="<?php echo base_url();?>admin/cashbook">Cashbook</a></li>
                            <li><a href="<?php echo base_url();?>admin/daily_cashbook">Daily Cashbook</a></li>
                            <li><a href="<?php echo base_url();?>admin/bank_statement_report">Bank Statement Report</a></li>
                            <li><a href="<?php echo base_url();?>admin/daily_expense">Daily Expense</a></li>
                            <li><a href="<?php echo base_url();?>admin/journal_voucher">Journal Voucher</a></li>
                            <li><a href="<?php echo base_url();?>admin/journal_voucher_report">Journal Voucher Report</a></li>
                        </ul>
                    </li>

                    <!-- Reports -->
                    <li><a href="javascript:void(0);" class="waves-effect"><i class="fa fa-bar-chart" data-icon="7"></i> <span class="hide-menu">Reports<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="<?php echo base_url();?>admin/standard_division_report">Standard &amp; Division Report</a></li>
                            <li><a href="<?php echo base_url();?>admin/leaving_certificate_report">Leaving Certificate Report</a></li>
                            <li><a href="<?php echo base_url();?>admin/religion_category_report">Religion Category Report</a></li>
                            <li><a href="<?php echo base_url();?>admin/gender_wise_report">Gender-wise Report</a></li>
                            <li><a href="<?php echo base_url();?>admin/uid_report">UID Report</a></li>
                            <li><a href="<?php echo base_url();?>admin/student_count_report">Student Count Report</a></li>
                        </ul>
                    </li>

                    <!-- Organization -->
                    <li><a href="javascript:void(0);" class="waves-effect"><i class="fa fa-building" data-icon="7"></i> <span class="hide-menu">Organization<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="<?php echo base_url();?>admin/org_details">Org Details</a></li>
                            <li><a href="<?php echo base_url();?>admin/org_documents">Org Documents</a></li>
                        </ul>
                    </li>

                    <!-- User Management -->
                    <li><a href="javascript:void(0);" class="waves-effect"><i class="fa fa-user-plus" data-icon="7"></i> <span class="hide-menu">User Management<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="<?php echo base_url();?>admin/new_user">New User</a></li>
                        </ul>
                    </li>

                    <!-- Logout -->
                    <li><a href="<?php echo base_url();?>login/logout" class="waves-effect"><i class="fa fa-power-off p-r-10"></i> <span class="hide-menu">Logout</span></a></li>

                </ul>
            </div>
        </div>
