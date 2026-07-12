<!-- Fonts and Stylesheets -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
.dashboard-wrapper {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    color: #1e293b;
    margin-top: 15px;
}

.dashboard-wrapper h1, 
.dashboard-wrapper h2, 
.dashboard-wrapper h3, 
.dashboard-wrapper h4, 
.dashboard-wrapper h5, 
.dashboard-wrapper h6, 
.dashboard-wrapper span, 
.dashboard-wrapper p, 
.dashboard-wrapper div, 
.dashboard-wrapper td, 
.dashboard-wrapper th {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
}

.dashboard-card-premium {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid rgba(226, 232, 240, 0.7);
    box-shadow: 0 12px 30px -10px rgba(15, 23, 42, 0.03), 0 4px 12px -5px rgba(15, 23, 42, 0.02);
    padding: 24px;
    margin-bottom: 24px;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
}

.dashboard-card-premium:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.08), 0 8px 20px -6px rgba(15, 23, 42, 0.04);
    border-color: rgba(203, 213, 225, 0.8);
}

.dashboard-card-premium::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: transparent;
    transition: background 0.3s ease;
}

.card-accent-students::before { background: linear-gradient(90deg, #4f46e5, #818cf8); }
.card-accent-teachers::before { background: linear-gradient(90deg, #0ea5e9, #38bdf8); }
.card-accent-parents::before { background: linear-gradient(90deg, #10b981, #34d399); }
.card-accent-assignments::before { background: linear-gradient(90deg, #8b5cf6, #a78bfa); }
.card-accent-expense::before { background: linear-gradient(90deg, #f43f5e, #fb7185); }
.card-accent-income::before { background: linear-gradient(90deg, #0d9488, #14b8a6); }
.card-accent-admin::before { background: linear-gradient(90deg, #4b5563, #9ca3af); }
.card-accent-attendance::before { background: linear-gradient(90deg, #d97706, #fbbf24); }

.stats-card-layout {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.stats-card-main {
    display: flex;
    align-items: center;
    gap: 20px;
}

.stats-icon-box {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.4s ease;
}

.stats-icon-box i {
    font-size: 24px;
    color: #ffffff !important;
}

.dashboard-card-premium:hover .stats-icon-box {
    transform: scale(1.1) rotate(4deg);
}

.students-gradient {
    background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
    box-shadow: 0 8px 20px -6px rgba(79, 70, 229, 0.3);
}
.teachers-gradient {
    background: linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%);
    box-shadow: 0 8px 20px -6px rgba(2, 132, 199, 0.3);
}
.parents-gradient {
    background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    box-shadow: 0 8px 20px -6px rgba(5, 150, 105, 0.3);
}
.assignments-gradient {
    background: linear-gradient(135deg, #7c3aed 0%, #8b5cf6 100%);
    box-shadow: 0 8px 20px -6px rgba(124, 58, 237, 0.3);
}
.expense-gradient {
    background: linear-gradient(135deg, #e11d48 0%, #f43f5e 100%);
    box-shadow: 0 8px 20px -6px rgba(225, 29, 72, 0.3);
}
.income-gradient {
    background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
    box-shadow: 0 8px 20px -6px rgba(13, 148, 136, 0.3);
}
.admin-gradient {
    background: linear-gradient(135deg, #4b5563 0%, #6b7280 100%);
    box-shadow: 0 8px 20px -6px rgba(75, 85, 99, 0.3);
}
.attendance-gradient {
    background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
    box-shadow: 0 8px 20px -6px rgba(217, 119, 6, 0.3);
}

.stats-number {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1;
    margin-bottom: 4px;
}

.stats-text {
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Section headers */
.premium-section-title {
    font-size: 18px;
    font-weight: 800;
    color: #0f172a;
    margin-top: 15px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.premium-section-title::before {
    content: '';
    width: 6px;
    height: 24px;
    background: #4f46e5;
    border-radius: 9999px;
    display: inline-block;
}

/* Chart and Table Custom Cards */
.card-header-premium {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 18px;
    margin-bottom: 22px;
}

.card-title-premium {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-subtitle-premium {
    font-size: 12px;
    color: #64748b;
    font-weight: 400;
    margin-top: 4px;
}

.card-badge {
    padding: 6px 14px;
    font-size: 11px;
    font-weight: 700;
    border-radius: 9999px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-students { background-color: #e0e7ff; color: #4f46e5; }
.badge-teachers { background-color: #e0f2fe; color: #0284c7; }
.badge-analytics { background-color: #f3e8ff; color: #7c3aed; }
.badge-finance { background-color: #ffe4e6; color: #e11d48; }

/* Tables styling */
.premium-table {
    width: 100%;
    margin-bottom: 0;
}

.premium-table th {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #475569;
    border-bottom: 2px solid #f1f5f9 !important;
    padding: 14px 16px !important;
    background-color: #f8fafc;
}

.premium-table td {
    padding: 14px 16px !important;
    font-size: 13px;
    color: #334155;
    border-bottom: 1px solid #f1f5f9 !important;
    vertical-align: middle !important;
}

.premium-table tbody tr {
    transition: background-color 0.2s ease;
}

.premium-table tbody tr:hover {
    background-color: #f8fafc;
}

.avatar-container {
    position: relative;
    display: inline-block;
}

.avatar-img-premium {
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #ffffff;
    box-shadow: 0 4px 8px -2px rgba(15, 23, 42, 0.08), 0 2px 4px -2px rgba(15, 23, 42, 0.04);
    transition: all 0.3s ease;
}

.avatar-img-premium:hover {
    transform: scale(1.12);
    box-shadow: 0 8px 16px -4px rgba(15, 23, 42, 0.15);
}

.user-name-cell {
    font-weight: 700;
    color: #0f172a;
}

.user-email-cell {
    font-size: 12px;
    color: #64748b;
    font-weight: 400;
}

.user-phone-cell {
    font-size: 12px;
    font-weight: 500;
    color: #475569;
}

/* charts amcharts override */
.amcharts-chart-div a {
    display: none !important;
}
</style>

<div class="dashboard-wrapper">
    <!--row -->
    <div class="row">
        <!-- Students Count Card -->
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-card-premium card-accent-students">
                <div class="stats-card-layout">
                    <div class="stats-card-main">
                        <div class="stats-icon-box students-gradient">
                            <i class="ti-user"></i>
                        </div>
                        <div class="stats-data">
                            <div class="stats-number"><?php echo $this->db->count_all_results('student');?></div>
                            <div class="stats-text"><?php echo get_phrase('Students');?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Teachers Count Card -->
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-card-premium card-accent-teachers">
                <div class="stats-card-layout">
                    <div class="stats-card-main">
                        <div class="stats-icon-box teachers-gradient">
                            <i class="ti-user"></i>
                        </div>
                        <div class="stats-data">
                            <div class="stats-number"><?php echo $this->db->count_all_results('teacher');?></div>
                            <div class="stats-text"><?php echo get_phrase('Teachers');?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Parents Count Card -->
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-card-premium card-accent-parents">
                <div class="stats-card-layout">
                    <div class="stats-card-main">
                        <div class="stats-icon-box parents-gradient">
                            <i class="ti-user"></i>
                        </div>
                        <div class="stats-data">
                            <div class="stats-number"><?php echo $this->db->count_all_results('parent');?></div>
                            <div class="stats-text"><?php echo get_phrase('parents');?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assignments Count Card -->
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-card-premium card-accent-assignments">
                <div class="stats-card-layout">
                    <div class="stats-card-main">
                        <div class="stats-icon-box assignments-gradient">
                            <i class="ti-book"></i>
                        </div>
                        <div class="stats-data">
                            <div class="stats-number"><?php echo $this->db->count_all_results('assignment');?></div>
                            <div class="stats-text"><?php echo get_phrase('assignment');?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- row -->
    <div class="row">
        <!-- Expense Card -->
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-card-premium card-accent-expense">
                <div class="stats-card-layout">
                    <div class="stats-card-main">
                        <div class="stats-icon-box expense-gradient">
                            <i class="ti-money"></i>
                        </div>
                        <div class="stats-data">
                            <?php 
                            $this->db->select_sum('amount');
                            $this->db->from('payment');
                            $this->db->where('payment_type', 'expense');
                            $query = $this->db->get();
                            $expense_amount = $query->row()->amount;
                            ?>
                            <div class="stats-number">
                                <?php echo $this->db->get_where('settings', array('type' => 'currency'))->row()->description;?> 
                                <?php echo number_format($expense_amount ? $expense_amount : 0, 0);?>
                            </div>
                            <div class="stats-text"><?php echo get_phrase('Expense');?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Income Card -->
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-card-premium card-accent-income">
                <div class="stats-card-layout">
                    <div class="stats-card-main">
                        <div class="stats-icon-box income-gradient">
                            <i class="ti-money"></i>
                        </div>
                        <div class="stats-data">
                            <?php 
                            $this->db->select_sum('amount');
                            $this->db->from('payment');
                            $this->db->where('payment_type', 'income');
                            $query = $this->db->get();
                            $income_amount = $query->row()->amount; 
                            ?>
                            <div class="stats-number">
                                <?php echo $this->db->get_where('settings', array('type' => 'currency'))->row()->description;?> 
                                <?php echo number_format($income_amount ? $income_amount : 0, 0);?>
                            </div>
                            <div class="stats-text"><?php echo get_phrase('Income');?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Count Card -->
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-card-premium card-accent-admin">
                <div class="stats-card-layout">
                    <div class="stats-card-main">
                        <div class="stats-icon-box admin-gradient">
                            <i class="ti-wallet"></i>
                        </div>
                        <div class="stats-data">
                            <div class="stats-number"><?php echo $this->db->count_all_results('admin');?></div>
                            <div class="stats-text"><?php echo get_phrase('Admin');?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Card -->
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-card-premium card-accent-attendance">
                <div class="stats-card-layout">
                    <div class="stats-card-main">
                        <div class="stats-icon-box attendance-gradient">
                            <i class="ti-wallet"></i>
                        </div>
                        <div class="stats-data">
                            <div class="stats-number">
                                <?php 
                                $check_daily_attendance = array('date' => date('Y-m-d'), 'status' => '1');
                                $get_attendance_information = $this->db->get_where('attendance', $check_daily_attendance);
                                $display_attendance_here = $get_attendance_information->num_rows();
                                echo $display_attendance_here;
                                ?>
                            </div>
                            <div class="stats-text"><?php echo get_phrase('Attendance');?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/row -->

    <!-- .row -->
    <div class="row">
        <!-- Expense Analytics Pie Chart -->
        <div class="col-md-5 col-sm-12 col-xs-12">
            <div class="dashboard-card-premium">
                <div class="card-header-premium">
                    <div>
                        <h3 class="card-title-premium">
                            <i class="ti-pie-chart" style="color: #7c3aed;"></i>
                            <?php echo get_phrase('Expense Analysis');?>
                        </h3>
                        <div class="card-subtitle-premium">Distribution of expense types for <?php echo $running_year; ?></div>
                    </div>
                    <span class="card-badge badge-finance">Finance</span>
                </div>
                
                <style>
                #chartdiv1 {
                    width: 100%;
                    height: 380px;
                }
                </style>

                <!-- Chart code -->
                <script>
                am4core.ready(function() {
                    am4core.useTheme(am4themes_animated);
                    var chart = am4core.create("chartdiv1", am4charts.PieChart);

                    chart.data = [
                    <?php 
                    $select_expense = $this->db->get_where('payment', array('payment_type' => 'expense', 'year' => $running_year))->result_array();
                    foreach ($select_expense as $key => $expense_selected):?>
                        {
                            "country": "<?php echo addslashes($expense_selected['title']);?>",
                            "litres": <?php echo floatval($expense_selected['amount']);?>
                        }, 
                    <?php endforeach;?>
                    ];

                    var pieSeries = chart.series.push(new am4charts.PieSeries());
                    pieSeries.dataFields.value = "litres";
                    pieSeries.dataFields.category = "country";
                    pieSeries.innerRadius = am4core.percent(55);
                    pieSeries.ticks.template.disabled = true;
                    pieSeries.labels.template.disabled = true;

                    var rgm = new am4core.RadialGradientModifier();
                    rgm.brightnesses.push(-0.8, -0.8, -0.5, 0, -0.5);
                    pieSeries.slices.template.fillModifier = rgm;
                    pieSeries.slices.template.strokeModifier = rgm;
                    pieSeries.slices.template.strokeOpacity = 0.4;
                    pieSeries.slices.template.strokeWidth = 0;

                    chart.legend = new am4charts.Legend();
                    chart.legend.position = "bottom";
                });
                </script>

                <div id="chartdiv1"></div>
            </div>
        </div>

        <!-- Student Payments Column Chart -->
        <div class="col-md-7 col-sm-12 col-xs-12">
            <div class="dashboard-card-premium">
                <div class="card-header-premium">
                    <div>
                        <h3 class="card-title-premium">
                            <i class="ti-bar-chart" style="color: #10b981;"></i>
                            <?php echo get_phrase('Student Payments');?>
                        </h3>
                        <div class="card-subtitle-premium">Overview of tuition amount paid per student</div>
                    </div>
                    <span class="card-badge badge-analytics">Analytics</span>
                </div>

                <style>
                #chartdiv {
                    width: 100%;
                    height: 380px;
                }
                </style>

                <!-- Chart code -->
                <script>
                am4core.ready(function() {
                    am4core.useTheme(am4themes_animated);
                    var chart = am4core.create("chartdiv", am4charts.XYChart);
                    chart.hiddenState.properties.opacity = 0;
                    chart.paddingBottom = 30;

                    chart.data = [
                    <?php 
                    $select_student = $this->db->get_where('invoice', array('year' => $running_year))->result_array();
                    foreach ($select_student as $key => $student_selected):?>
                        {
                            "name": "<?php echo addslashes($this->crud_model->get_type_name_by_id('student', $student_selected['student_id']));?>",
                            "steps": <?php echo floatval($student_selected['amount_paid']);?>,
                            "href": "<?php echo base_url();?>uploads/student_image/<?php echo $student_selected['student_id']. '.jpg';?>"
                        }, 
                    <?php endforeach;?>
                    ];

                    var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
                    categoryAxis.dataFields.category = "name";
                    categoryAxis.renderer.grid.template.strokeOpacity = 0;
                    categoryAxis.renderer.minGridDistance = 15;
                    categoryAxis.renderer.labels.template.dy = 35;
                    categoryAxis.renderer.tooltip.dy = 35;

                    var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
                    valueAxis.renderer.inside = true;
                    valueAxis.renderer.labels.template.fillOpacity = 0.3;
                    valueAxis.renderer.grid.template.strokeOpacity = 0;
                    valueAxis.min = 0;
                    valueAxis.cursorTooltipEnabled = false;
                    valueAxis.renderer.baseGrid.strokeOpacity = 0;

                    var series = chart.series.push(new am4charts.ColumnSeries);
                    series.dataFields.valueY = "steps";
                    series.dataFields.categoryX = "name";
                    series.tooltipText = "{valueY.value}";
                    series.tooltip.pointerOrientation = "vertical";
                    series.tooltip.dy = -6;
                    series.columnsContainer.zIndex = 100;

                    var columnTemplate = series.columns.template;
                    columnTemplate.width = am4core.percent(50);
                    columnTemplate.maxWidth = 50;
                    columnTemplate.column.cornerRadius(60, 60, 10, 10);
                    columnTemplate.strokeOpacity = 0;

                    series.heatRules.push({ target: columnTemplate, property: "fill", dataField: "valueY", min: am4core.color("#818cf8"), max: am4core.color("#4f46e5") });
                    series.mainContainer.mask = undefined;

                    var cursor = new am4charts.XYCursor();
                    chart.cursor = cursor;
                    cursor.lineX.disabled = true;
                    cursor.lineY.disabled = true;
                    cursor.behavior = "none";

                    var bullet = columnTemplate.createChild(am4charts.CircleBullet);
                    bullet.circle.radius = 24;
                    bullet.valign = "bottom";
                    bullet.align = "center";
                    bullet.isMeasured = true;
                    bullet.mouseEnabled = false;
                    bullet.verticalCenter = "bottom";
                    bullet.interactionsEnabled = false;

                    var hoverState = bullet.states.create("hover");
                    var outlineCircle = bullet.createChild(am4core.Circle);
                    outlineCircle.adapter.add("radius", function (radius, target) {
                        var circleBullet = target.parent;
                        return circleBullet.circle.pixelRadius + 6;
                    })

                    var image = bullet.createChild(am4core.Image);
                    image.width = 48;
                    image.height = 48;
                    image.horizontalCenter = "middle";
                    image.verticalCenter = "middle";
                    image.propertyFields.href = "href";

                    image.adapter.add("mask", function (mask, target) {
                        var circleBullet = target.parent;
                        return circleBullet.circle;
                    })

                    var previousBullet;
                    chart.cursor.events.on("cursorpositionchanged", function (event) {
                        var dataItem = series.tooltipDataItem;

                        if (dataItem.column) {
                            var bullet = dataItem.column.children.getIndex(1);

                            if (previousBullet && previousBullet != bullet) {
                                previousBullet.isHover = false;
                            }

                            if (previousBullet != bullet) {
                                var hs = bullet.states.getKey("hover");
                                hs.properties.dy = -bullet.parent.pixelHeight + 24;
                                bullet.isHover = true;
                                previousBullet = bullet;
                            }
                        }
                    })
                });
                </script>

                <div id="chartdiv"></div>
            </div>
        </div>
    </div>
    <!-- /.row -->
   
    <!-- .row -->
    <div class="row">
        <!-- Recently Added Teachers Table -->
        <div class="col-sm-6">
            <div class="dashboard-card-premium">
                <div class="card-header-premium">
                    <div>
                        <h3 class="card-title-premium">
                            <i class="ti-user" style="color: #0ea5e9;"></i>
                            <?php echo get_phrase('Recently Added Teachers');?>
                        </h3>
                        <div class="card-subtitle-premium">Latest registered academic staff members</div>
                    </div>
                    <span class="card-badge badge-teachers">Staff</span>
                </div>
                <div class="table-responsive">
                    <table class="table premium-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $get_teacher_from_model = $this->crud_model->list_all_teacher_and_order_with_teacher_id();
                            foreach ($get_teacher_from_model as $key => $teacher):?>
                                <tr>
                                    <td>
                                        <div class="avatar-container">
                                            <img src="<?php echo $teacher['face_file'];?>" class="avatar-img-premium" width="40px" height="40px">
                                        </div>
                                    </td>
                                    <td class="user-name-cell"><?php echo $teacher['name'];?></td>
                                    <td class="user-email-cell"><?php echo $teacher['email'];?></td>
                                    <td class="user-phone-cell"><?php echo $teacher['phone'];?></td>
                                </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recently Added Students Table -->
        <div class="col-sm-6">
            <div class="dashboard-card-premium">
                <div class="card-header-premium">
                    <div>
                        <h3 class="card-title-premium">
                            <i class="ti-user" style="color: #4f46e5;"></i>
                            <?php echo get_phrase('Recently Added Students');?>
                        </h3>
                        <div class="card-subtitle-premium">Latest enrolled student profiles</div>
                    </div>
                    <span class="card-badge badge-students">Students</span>
                </div>
                <div class="table-responsive">
                    <table class="table premium-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $get_student_from_model = $this->crud_model->list_all_student_and_order_with_student_id();
                            foreach ($get_student_from_model as $key => $student):?>
                                <tr>
                                    <td>
                                        <div class="avatar-container">
                                            <img src="<?php echo $student['face_file'];?>" class="avatar-img-premium" width="40px" height="40px">
                                        </div>
                                    </td>
                                    <td class="user-name-cell"><?php echo $student['name'];?></td>
                                    <td class="user-email-cell"><?php echo $student['email'];?></td>
                                    <td class="user-phone-cell"><?php echo $student['phone'];?></td>
                                </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->
</div>