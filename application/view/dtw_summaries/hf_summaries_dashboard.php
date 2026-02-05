<div class="dashboard-container">
    <!-- Header Section -->
    <div class="dashboard-header">
        <h2>HEALTH FACILITIES SUBMISSIONS</h2>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="">
                <div class="filter-group">
                    <!-- Area and Disease Filters -->
                    <div class="filter-item">
                        <label for="region">Region (Province)</label>
                        <select id="region" class="filter-select" name="region" onchange="updateDistricts(this.value)">
                            <option value="">All Regions</option>
                            <?php 
                            if (!empty($provinces) && is_array($provinces)): 
                                foreach ($provinces as $province): 
                                    $provinceName = isset($province['province']) ? $province['province'] : (is_string($province) ? $province : '');
                                    if (!empty($provinceName)):
                            ?>
                            <option value="<?php echo htmlspecialchars($provinceName); ?>"
                                <?php echo !empty($filters['current_region']) && $filters['current_region'] == $provinceName ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($provinceName); ?>
                            </option>
                            <?php 
                                    endif;
                                endforeach;
                            endif; 
                            ?>
                        </select>
                    </div>
                    
                    <div class="filter-item">
                        <label for="district">District</label>
                        <select id="district" class="filter-select" name="district">
                            <option value="">All Districts</option>
                            <?php 
                            // Show districts based on selected region OR show all if no region selected
                            if (!empty($filters['current_region']) && !empty($districtsForSelectedProvince) && is_array($districtsForSelectedProvince)):
                                foreach ($districtsForSelectedProvince as $district): 
                                    $districtName = '';
                                    if (is_array($district)) {
                                        $districtName = isset($district['district']) ? $district['district'] : (isset($district['name']) ? $district['name'] : '');
                                    } else {
                                        $districtName = (string)$district;
                                    }
                                    if (!empty($districtName)):
                            ?>
                            <option value="<?php echo htmlspecialchars($districtName); ?>"
                                <?php echo !empty($filters['current_district']) && $filters['current_district'] == $districtName ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($districtName); ?>
                            </option>
                            <?php 
                                    endif;
                                endforeach;
                            // If no province selected, show all districts
                            elseif (empty($filters['current_region']) && !empty($allDistricts)):
                                foreach ($allDistricts as $district):
                            ?>
                            <option value="<?php echo htmlspecialchars($district); ?>"
                                <?php echo !empty($filters['current_district']) && $filters['current_district'] == $district ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($district); ?>
                            </option>
                            <?php 
                                endforeach;
                            endif; 
                            ?>
                        </select>
                    </div>
                    
                    <div class="filter-item">
                        <label for="disease">Disease</label>
                        <select id="disease" class="filter-select" name="disease">
                            <option value="">All Diseases</option>
                            <option value="ONCHO" <?php echo !empty($filters['current_disease']) && $filters['current_disease'] == 'ONCHO' ? 'selected' : ''; ?>>ONCHO</option>
                            <option value="SCHISTO" <?php echo !empty($filters['current_disease']) && $filters['current_disease'] == 'SCHISTO' ? 'selected' : ''; ?>>SCHISTO</option>
                            <option value="LF" <?php echo !empty($filters['current_disease']) && $filters['current_disease'] == 'LF' ? 'selected' : ''; ?>>LF</option>
                            <option value="STH" <?php echo !empty($filters['current_disease']) && $filters['current_disease'] == 'STH' ? 'selected' : ''; ?>>STH</option>
                        </select>
                    </div>
                    
                    <!-- Time Filters -->
                    <div class="filter-item">
                        <label for="year">Year</label>
                        <select id="year" class="filter-select" name="year">
                            <option value="">All Years</option>
                            <?php 
                            // Get years from submission data
                            $yearsFromData = [];
                            if (!empty($submissions) && is_array($submissions)) {
                                foreach ($submissions as $sub) {
                                    if (!empty($sub['submitted_by'])) {
                                        $year = date('Y', strtotime($sub['submitted_by']));
                                        if (!in_array($year, $yearsFromData)) {
                                            $yearsFromData[] = $year;
                                        }
                                    }
                                }
                            }
                            
                            // Sort years descending
                            rsort($yearsFromData);
                            
                            // If no years from data, show default range
                            if (empty($yearsFromData)) {
                                $currentYear = date('Y');
                                for ($y = $currentYear; $y >= 2020; $y--) {
                                    $yearsFromData[] = $y;
                                }
                            }
                            
                            foreach ($yearsFromData as $year): 
                            ?>
                            <option value="<?php echo $year; ?>" <?php echo !empty($filters['current_year']) && $filters['current_year'] == $year ? 'selected' : ''; ?>>
                                <?php echo $year; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-item">
                        <label for="month">Month</label>
                        <select id="month" class="filter-select" name="month">
                            <option value="">All Months</option>
                            <?php 
                            // Month names mapping
                            $monthNames = [
                                '01' => 'January', '02' => 'February', '03' => 'March',
                                '04' => 'April', '05' => 'May', '06' => 'June',
                                '07' => 'July', '08' => 'August', '09' => 'September',
                                '10' => 'October', '11' => 'November', '12' => 'December'
                            ];
                            
                            // Show months based on selected year
                            $availableMonths = [];
                            if (!empty($filters['current_year']) && isset($monthsByYear[$filters['current_year']])) {
                                $availableMonths = $monthsByYear[$filters['current_year']];
                                sort($availableMonths); // Sort months 01-12
                            }
                            
                            // If no year selected or show all months, display all
                            if (empty($filters['current_year'])) {
                                $availableMonths = range(1, 12);
                            }
                            
                            foreach ($availableMonths as $monthNum):
                                $monthStr = str_pad($monthNum, 2, '0', STR_PAD_LEFT);
                                $monthName = isset($monthNames[$monthStr]) ? $monthNames[$monthStr] : "Month $monthStr";
                            ?>
                            <option value="<?php echo $monthStr; ?>" 
                                    <?php echo !empty($filters['current_month']) && $filters['current_month'] == $monthStr ? 'selected' : ''; ?>>
                                <?php echo $monthName; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-buttons">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="?" class="btn btn-secondary">Clear All Filters</a>
                    </div>
                </div>
                
            </form>
        </div>
        
        <!-- Summary Cards -->
        <div class="summary-cards">
            <?php
            // Calculate summary statistics from FILTERED submissions
            $facilitiesCount = !empty($submissions) ? count($submissions) : 0;
            
            $totalPopulation = 0;
            $totalTreated = 0;
            $totalCoverage = 0;
            $totalTrained = 0;
            
            if (!empty($submissions) && is_array($submissions)) {
                foreach ($submissions as $sub) {
                    // Population
                    $totalPopulation += isset($sub['population_total_total']) ? (int)$sub['population_total_total'] : 0;
                    
                    // Treated (IVM + ALB + PZQ)
                    $totalTreated += (isset($sub['coverage_ivm_total']) ? (int)$sub['coverage_ivm_total'] : 0) + 
                                    (isset($sub['coverage_alb_total']) ? (int)$sub['coverage_alb_total'] : 0) + 
                                    (isset($sub['coverage_pzq_total']) ? (int)$sub['coverage_pzq_total'] : 0);
                    
                    // Trained (all categories)
                    $totalTrained += (isset($sub['trainings_frontline_hw_new_total']) ? (int)$sub['trainings_frontline_hw_new_total'] : 0) +
                                    (isset($sub['trainings_frontline_hw_retrained_total']) ? (int)$sub['trainings_frontline_hw_retrained_total'] : 0) +
                                    (isset($sub['trainings_teachers_new_total']) ? (int)$sub['trainings_teachers_new_total'] : 0) +
                                    (isset($sub['trainings_teachers_retrained_total']) ? (int)$sub['trainings_teachers_retrained_total'] : 0) +
                                    (isset($sub['trainings_drug_distributors_new_total']) ? (int)$sub['trainings_drug_distributors_new_total'] : 0) +
                                    (isset($sub['trainings_drug_distributors_retrained_total']) ? (int)$sub['trainings_drug_distributors_retrained_total'] : 0);
                }
                
                // Calculate average coverage
                if ($totalPopulation > 0) {
                    $totalCoverage = ($totalTreated / $totalPopulation) * 100;
                }
            }
            ?>
            
            <div class="card">
                <div class="card-icon">🏥</div>
                <div class="card-content">
                    <div class="card-value"><?php echo $facilitiesCount; ?></div>
                    <div class="card-label">Facilities</div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-icon">👥</div>
                <div class="card-content">
                    <div class="card-value"><?php echo number_format($totalPopulation); ?></div>
                    <div class="card-label">Population</div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-icon">💊</div>
                <div class="card-content">
                    <div class="card-value"><?php echo number_format($totalTreated); ?></div>
                    <div class="card-label">Treated</div>
                </div>
            </div>
                        
            
            <div class="card">
                <div class="card-icon">🎓</div>
                <div class="card-content">
                    <div class="card-value"><?php echo number_format($totalTrained); ?></div>
                    <div class="card-label">Trained</div>
                </div>
            </div>

            <div class="card download-card" onclick="downloadExcel()" style="cursor: pointer;">
                <div class="card-icon">📥</div>
                <div class="card-content">
                    <div class="card-value">Download</div>
                    <div class="card-label">Excel Report</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="data-table-container">
        <?php if (!empty($submissions) && is_array($submissions)): ?>
        <div class="table-responsive">
            <table class="mda-data-table">
                <thead>
                    <!-- First Header Row - Main Group Headers -->
                    <tr class="main-header-row">
                        <th rowspan="5" class="group-border-left group-border-right">Health Facility</th>
                        <th rowspan="5" class="group-border-right">Ward</th>
                        <th rowspan="5" class="group-border-right">Disease</th>
                        <th rowspan="5" class="group-border-right">MDA Dates</th>
                        
                        <!-- STATISTICS Group -->
                        <th colspan="4" class="group-header group-statistics group-border-left group-border-right">STATISTICS</th>
                        
                        <!-- ADVOCACY Group -->
                        <th colspan="10" class="group-header group-advocacy group-border-left group-border-right">ADVOCACY</th>
                        
                        <!-- TRAININGS Group -->
                        <th colspan="6" class="group-header group-trainings group-border-left group-border-right">TRAININGS</th>
                        
                        <!-- POPULATION Group -->
                        <th colspan="5" class="group-header group-population group-border-left group-border-right">POPULATION</th>
                        
                        <!-- COVERAGE Group -->
                        <th colspan="18" class="group-header group-coverage group-border-left group-border-right">COVERAGE</th>
                        
                        <!-- MEDICINES Group -->
                        <th colspan="15" class="group-header group-medicines group-border-left group-border-right">MEDICINES</th>
                    </tr>
                    
                    <!-- Second Header Row - Advocacy & Coverage Sub-Groups -->
                    <tr class="sub-header-row">
                        <!-- Statistics (no sub-groups) -->
                        <td colspan="4"></td>
                        
                        <!-- Advocacy Sub-Groups -->
                        <td colspan="5" class="sub-group-header sub-group-advocacy group-border-left"># of People Reached</td>
                        <td colspan="5" class="sub-group-header sub-group-advocacy group-border-right"># of Meetings</td>
                        
                        <!-- Trainings (no sub-groups) -->
                        <td colspan="6"></td>
                        
                        <!-- Population (no sub-groups) -->
                        <td colspan="5"></td>
                        
                        <!-- Coverage Sub-Groups -->
                        <td colspan="6" class="sub-group-header sub-group-coverage group-border-left">IVM</td>
                        <td colspan="6" class="sub-group-header sub-group-coverage">ALB</td>
                        <td colspan="6" class="sub-group-header sub-group-coverage group-border-right">PZQ</td>
                        
                        <!-- Medicines Sub-Groups -->
                        <td colspan="5" class="sub-group-header sub-group-medicines group-border-left">IVM</td>
                        <td colspan="5" class="sub-group-header sub-group-medicines">PZQ</td>
                        <td colspan="5" class="sub-group-header sub-group-medicines group-border-right">ALB</td>
                    </tr>
                    
                    <!-- Third Header Row - Column Group Headers -->
                    <tr class="column-group-row">
                        <!-- Statistics Columns -->
                        <th class="group-border-left"># Villages</th>
                        <th># Hamlets</th>
                        <th># Households</th>
                        <th class="group-border-right"># Pri Schools</th>
                        
                        <!-- Advocacy - People Reached Columns -->
                        <th class="group-border-left">Village Leaders</th>
                        <th>Ward Leaders</th>
                        <th>Councilors</th>
                        <th>Citizens</th>
                        <th>Total</th>
                        
                        <!-- Advocacy - Meetings Columns -->
                        <th>Village Leaders</th>
                        <th>Ward Leaders</th>
                        <th>Councilors</th>
                        <th>Citizens</th>
                        <th class="group-border-right">Total</th>
                        
                        <!-- Trainings Columns -->
                        <th class="group-border-left">New HW</th>
                        <th>Retained HW</th>
                        <th>New Teachers</th>
                        <th>Retained Teachers</th>
                        <th>New DD</th>
                        <th class="group-border-right">Retained DD</th>
                        
                        <!-- Population Columns -->
                        <th class="group-border-left">Total Pop</th>
                        <th>Children <5</th>
                        <th>Enrolled SAC</th>
                        <th>Non-Enrolled SAC</th>
                        <th class="group-border-right">Total SAC</th>
                        
                        <!-- Coverage IVM Columns -->
                        <th class="group-border-left"># Treated (E)</th>
                        <th>% Coverage</th>
                        <th># SAE (F)</th>
                        <th>% With SAE</th>
                        <th># Inked (G)</th>
                        <th>% Inked</th>
                        
                        <!-- Coverage ALB Columns -->
                        <th># Treated (E)</th>
                        <th>% Coverage</th>
                        <th># SAE (F)</th>
                        <th>% With SAE</th>
                        <th># Inked (G)</th>
                        <th>% Inked</th>
                        
                        <!-- Coverage PZQ Columns -->
                        <th># Treated (E)</th>
                        <th>% Coverage</th>
                        <th># SAE (F)</th>
                        <th>% With SAE</th>
                        <th># Inked (G)</th>
                        <th class="group-border-right">% Inked</th>
                        
                        <!-- Medicines IVM Columns -->
                        <th class="group-border-left">Opening (H)</th>
                        <th>Received (I)</th>
                        <th>Total</th>
                        <th>Used</th>
                        <th>Damaged/Lost</th>
                        
                        <!-- Medicines PZQ Columns -->
                        <th>Opening (H)</th>
                        <th>Received (I)</th>
                        <th>Total</th>
                        <th>Used</th>
                        <th>Damaged/Lost</th>
                        
                        <!-- Medicines ALB Columns -->
                        <th>Opening (H)</th>
                        <th>Received (I)</th>
                        <th>Total</th>
                        <th>Used</th>
                        <th class="group-border-right">Damaged/Lost</th>
                    </tr>
                    
                    <!-- Fourth Header Row - Column Headers -->
                    <tr class="column-header-row">
                        <!-- Statistics (no headers) -->
                        <td colspan="4"></td>
                        
                        <!-- Advocacy - People Reached Headers -->
                        <td class="group-border-left">Total</td>
                        <td>Total</td>
                        <td>Total</td>
                        <td>Total</td>
                        <td>Total</td>
                        
                        <!-- Advocacy - Meetings Headers -->
                        <td>Count</td>
                        <td>Count</td>
                        <td>Count</td>
                        <td>Count</td>
                        <td class="group-border-right">Total</td>
                        
                        <!-- Trainings Headers -->
                        <td class="group-border-left">Total</td>
                        <td>Total</td>
                        <td>Total</td>
                        <td>Total</td>
                        <td>Total</td>
                        <td class="group-border-right">Total</td>
                        
                        <!-- Population Headers -->
                        <td class="group-border-left">Total</td>
                        <td>Total</td>
                        <td>Total</td>
                        <td>Total</td>
                        <td class="group-border-right">Total</td>
                        
                        <!-- Coverage IVM Headers -->
                        <td class="group-border-left">Total</td>
                        <td>%</td>
                        <td>Count</td>
                        <td>%</td>
                        <td>Total</td>
                        <td>%</td>
                        
                        <!-- Coverage ALB Headers -->
                        <td>Total</td>
                        <td>%</td>
                        <td>Count</td>
                        <td>%</td>
                        <td>Total</td>
                        <td>%</td>
                        
                        <!-- Coverage PZQ Headers -->
                        <td>Total</td>
                        <td>%</td>
                        <td>Count</td>
                        <td>%</td>
                        <td>Total</td>
                        <td class="group-border-right">%</td>
                        
                        <!-- Medicines IVM Headers -->
                        <td class="group-border-left">Tablets</td>
                        <td>Tablets</td>
                        <td>Tablets</td>
                        <td>Tablets</td>
                        <td>Tablets</td>
                        
                        <!-- Medicines PZQ Headers -->
                        <td>Tablets</td>
                        <td>Tablets</td>
                        <td>Tablets</td>
                        <td>Tablets</td>
                        <td>Tablets</td>
                        
                        <!-- Medicines ALB Headers -->
                        <td>Tablets</td>
                        <td>Tablets</td>
                        <td>Tablets</td>
                        <td>Tablets</td>
                        <td class="group-border-right">Tablets</td>
                    </tr>
                    
                    <!-- Fifth Header Row - Gender Headers -->
                    <tr class="gender-header-row">
                        <!-- Statistics (no gender) -->
                        <td colspan="4"></td>
                        
                        <!-- Advocacy - People Reached (gender for each) -->
                        <td class="group-border-left"></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        
                        <!-- Advocacy - Meetings (no gender) -->
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="group-border-right"></td>
                        
                        <!-- Trainings (gender for each) -->
                        <td class="group-border-left"></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="group-border-right"></td>
                        
                        <!-- Population (gender for each) -->
                        <td class="group-border-left"></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="group-border-right"></td>
                        
                        <!-- Coverage IVM (gender for treated and inked) -->
                        <td class="group-border-left"></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        
                        <!-- Coverage ALB (gender for treated and inked) -->
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        
                        <!-- Coverage PZQ (gender for treated and inked) -->
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="group-border-right"></td>
                        
                        <!-- Medicines (no gender) -->
                        <td colspan="5" class="group-border-left"></td>
                        <td colspan="5"></td>
                        <td colspan="5" class="group-border-right"></td>
                    </tr>
                </thead>
                
                <tbody>
                    <?php 
                    if (!empty($submissions) && is_array($submissions)):
                        foreach ($submissions as $index => $sub): 
                    ?>
                    <?php 
                    // Calculate percentages with safe defaults
                    $total_pop = isset($sub['population_total_total']) ? (int)$sub['population_total_total'] : 1;
                    $total_sac = isset($sub['population_school_age_total']) ? (int)$sub['population_school_age_total'] : 1;
                    
                    // IVM Calculations
                    $ivm_treated = isset($sub['coverage_ivm_total']) ? (int)$sub['coverage_ivm_total'] : 0;
                    $ivm_sae_total = isset($sub['coverage_sae_ivm_total']) ? (int)$sub['coverage_sae_ivm_total'] : 0;
                    $ivm_inked_total = isset($sub['coverage_inked_ivm_total']) ? (int)$sub['coverage_inked_ivm_total'] : 0;
                    $ivm_coverage = $total_pop > 0 ? ($ivm_treated / $total_pop) * 100 : 0;
                    $ivm_sae_percentage = $ivm_treated > 0 ? ($ivm_sae_total / $ivm_treated) * 100 : 0;
                    $ivm_inked_percentage = $ivm_treated > 0 ? ($ivm_inked_total / $ivm_treated) * 100 : 0;
                    
                    // ALB Calculations
                    $alb_treated = isset($sub['coverage_alb_total']) ? (int)$sub['coverage_alb_total'] : 0;
                    $alb_sae_total = isset($sub['coverage_sae_alb_total']) ? (int)$sub['coverage_sae_alb_total'] : 0;
                    $alb_inked_total = isset($sub['coverage_inked_alb_total']) ? (int)$sub['coverage_inked_alb_total'] : 0;
                    $alb_coverage = $total_pop > 0 ? ($alb_treated / $total_pop) * 100 : 0;
                    $alb_sae_percentage = $alb_treated > 0 ? ($alb_sae_total / $alb_treated) * 100 : 0;
                    $alb_inked_percentage = $alb_treated > 0 ? ($alb_inked_total / $alb_treated) * 100 : 0;
                    
                    // PZQ Calculations
                    $pzq_treated = isset($sub['coverage_pzq_total']) ? (int)$sub['coverage_pzq_total'] : 0;
                    $pzq_sae_total = isset($sub['coverage_sae_pzq_total']) ? (int)$sub['coverage_sae_pzq_total'] : 0;
                    $pzq_inked_total = isset($sub['coverage_inked_pzq_total']) ? (int)$sub['coverage_inked_pzq_total'] : 0;
                    $pzq_coverage = $total_sac > 0 ? ($pzq_treated / $total_sac) * 100 : 0;
                    $pzq_sae_percentage = $pzq_treated > 0 ? ($pzq_sae_total / $pzq_treated) * 100 : 0;
                    $pzq_inked_percentage = $pzq_treated > 0 ? ($pzq_inked_total / $pzq_treated) * 100 : 0;
                    
                    // Medicine calculations
                    $ivm_opening = isset($sub['medicines_ivm_opening']) ? (int)$sub['medicines_ivm_opening'] : 0;
                    $ivm_received = isset($sub['medicines_ivm_received']) ? (int)$sub['medicines_ivm_received'] : 0;
                    $ivm_total = $ivm_opening + $ivm_received;
                    
                    $alb_opening = isset($sub['medicines_alb_opening']) ? (int)$sub['medicines_alb_opening'] : 0;
                    $alb_received = isset($sub['medicines_alb_received']) ? (int)$sub['medicines_alb_received'] : 0;
                    $alb_total = $alb_opening + $alb_received;
                    
                    $pzq_opening = isset($sub['medicines_pzq_opening']) ? (int)$sub['medicines_pzq_opening'] : 0;
                    $pzq_received = isset($sub['medicines_pzq_received']) ? (int)$sub['medicines_pzq_received'] : 0;
                    $pzq_total = $pzq_opening + $pzq_received;
                    ?>
                    <tr class="<?php echo $index % 2 == 0 ? 'even-row' : 'odd-row'; ?>">
                        <!-- Basic Info -->
                        <td class="group-border-left">
                            <div class="facility-name"><?php echo htmlspecialchars(isset($sub['hfacility_name']) ? $sub['hfacility_name'] : 'N/A'); ?></div>
                            <div class="facility-level muted-text"><?php echo htmlspecialchars(isset($sub['facility_level']) ? $sub['facility_level'] : ''); ?></div>
                        </td>
                        
                        <td><?php echo htmlspecialchars(isset($sub['ward']) ? $sub['ward'] : 'N/A'); ?></td>
                        
                        <!-- Disease Column -->
                        <td><?php echo htmlspecialchars(isset($sub['disease']) ? $sub['disease'] : 'N/A'); ?></td>
                        
                        <!-- MDA Dates -->
                        <td class="group-border-right">
                            <?php if (!empty($sub['mda_start_date'])): ?>
                            <div class="date-start"><?php echo date('d/m/Y', strtotime($sub['mda_start_date'])); ?></div>
                            <?php if (!empty($sub['mda_end_date'])): ?>
                            <div class="date-end muted-text">to <?php echo date('d/m/Y', strtotime($sub['mda_end_date'])); ?></div>
                            <?php endif; ?>
                            <?php else: ?>
                            <div class="muted-text">Not specified</div>
                            <?php endif; ?>
                        </td>
                        
                        <!-- STATISTICS -->
                        <td class="group-border-left"><?php echo isset($sub['statistics_number_of_villages']) ? $sub['statistics_number_of_villages'] : '0'; ?></td>
                        <td><?php echo isset($sub['statistics_number_of_hamlets']) ? $sub['statistics_number_of_hamlets'] : '0'; ?></td>
                        <td><?php echo isset($sub['statistics_number_of_households']) ? $sub['statistics_number_of_households'] : '0'; ?></td>
                        <td class="group-border-right"><?php echo isset($sub['statistics_number_of_primary_schools']) ? $sub['statistics_number_of_primary_schools'] : '0'; ?></td>
                        
                        <!-- ADVOCACY - People Reached -->
                        <!-- Village Leaders -->
                        <td class="group-border-left">
                            <div class="total-value"><?php echo isset($sub['advocacy_villages_total']) ? $sub['advocacy_villages_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['advocacy_villages_male']) ? $sub['advocacy_villages_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['advocacy_villages_fem']) ? $sub['advocacy_villages_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- Ward Leaders -->
                        <td>
                            <div class="total-value"><?php echo isset($sub['advocacy_ward_total']) ? $sub['advocacy_ward_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['advocacy_ward_male']) ? $sub['advocacy_ward_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['advocacy_ward_fem']) ? $sub['advocacy_ward_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- Councilors -->
                        <td>
                            <div class="total-value"><?php echo isset($sub['advocacy_councilors_total']) ? $sub['advocacy_councilors_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['advocacy_councilors_male']) ? $sub['advocacy_councilors_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['advocacy_councilors_fem']) ? $sub['advocacy_councilors_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- Citizens -->
                        <td>
                            <div class="total-value"><?php echo isset($sub['advocacy_citizens_total']) ? $sub['advocacy_citizens_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['advocacy_citizens_male']) ? $sub['advocacy_citizens_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['advocacy_citizens_fem']) ? $sub['advocacy_citizens_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- Total People Reached -->
                        <td>
                            <div class="total-value"><?php echo isset($sub['advocacy_total_total']) ? $sub['advocacy_total_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['advocacy_total_male']) ? $sub['advocacy_total_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['advocacy_total_fem']) ? $sub['advocacy_total_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- ADVOCACY - Meetings -->
                        <!-- Village Leaders Meetings -->
                        <td><?php echo isset($sub['advocacy_meetings_villages']) ? $sub['advocacy_meetings_villages'] : '0'; ?></td>
                        
                        <!-- Ward Leaders Meetings -->
                        <td><?php echo isset($sub['advocacy_meetings_ward']) ? $sub['advocacy_meetings_ward'] : '0'; ?></td>
                        
                        <!-- Councilors Meetings -->
                        <td><?php echo isset($sub['advocacy_meetings_councilors']) ? $sub['advocacy_meetings_councilors'] : '0'; ?></td>
                        
                        <!-- Citizens Meetings -->
                        <td><?php echo isset($sub['advocacy_meetings_citizens']) ? $sub['advocacy_meetings_citizens'] : '0'; ?></td>
                        
                        <!-- Total Meetings -->
                        <td class="group-border-right"><?php echo isset($sub['advocacy_meetings_total']) ? $sub['advocacy_meetings_total'] : '0'; ?></td>
                        
                        <!-- TRAININGS -->
                        <!-- New Health Workers -->
                        <td class="group-border-left">
                            <div class="total-value"><?php echo isset($sub['trainings_frontline_hw_new_total']) ? $sub['trainings_frontline_hw_new_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['trainings_frontline_hw_new_male']) ? $sub['trainings_frontline_hw_new_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['trainings_frontline_hw_new_fem']) ? $sub['trainings_frontline_hw_new_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- Retained Health Workers -->
                        <td>
                            <div class="total-value"><?php echo isset($sub['trainings_frontline_hw_retrained_total']) ? $sub['trainings_frontline_hw_retrained_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['trainings_frontline_hw_retrained_male']) ? $sub['trainings_frontline_hw_retrained_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['trainings_frontline_hw_retrained_fem']) ? $sub['trainings_frontline_hw_retrained_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- New Teachers -->
                        <td>
                            <div class="total-value"><?php echo isset($sub['trainings_teachers_new_total']) ? $sub['trainings_teachers_new_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['trainings_teachers_new_male']) ? $sub['trainings_teachers_new_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['trainings_teachers_new_fem']) ? $sub['trainings_teachers_new_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- Retained Teachers -->
                        <td>
                            <div class="total-value"><?php echo isset($sub['trainings_teachers_retrained_total']) ? $sub['trainings_teachers_retrained_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['trainings_teachers_retrained_male']) ? $sub['trainings_teachers_retrained_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['trainings_teachers_retrained_fem']) ? $sub['trainings_teachers_retrained_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- New Drug Distributors -->
                        <td>
                            <div class="total-value"><?php echo isset($sub['trainings_drug_distributors_new_total']) ? $sub['trainings_drug_distributors_new_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['trainings_drug_distributors_new_male']) ? $sub['trainings_drug_distributors_new_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['trainings_drug_distributors_new_fem']) ? $sub['trainings_drug_distributors_new_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- Retained Drug Distributors -->
                        <td class="group-border-right">
                            <div class="total-value"><?php echo isset($sub['trainings_drug_distributors_retrained_total']) ? $sub['trainings_drug_distributors_retrained_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['trainings_drug_distributors_retrained_male']) ? $sub['trainings_drug_distributors_retrained_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['trainings_drug_distributors_retrained_fem']) ? $sub['trainings_drug_distributors_retrained_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- POPULATION -->
                        <!-- Total Population -->
                        <td class="group-border-left">
                            <div class="total-value"><?php echo isset($sub['population_total_total']) ? $sub['population_total_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['population_total_male']) ? $sub['population_total_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['population_total_fem']) ? $sub['population_total_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- Children <5 -->
                        <td>
                            <div class="total-value"><?php echo isset($sub['population_children_0_5_total']) ? $sub['population_children_0_5_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['population_children_0_5_male']) ? $sub['population_children_0_5_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['population_children_0_5_fem']) ? $sub['population_children_0_5_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- Enrolled SAC -->
                        <td>
                            <div class="total-value"><?php echo isset($sub['population_enrolled_children_total']) ? $sub['population_enrolled_children_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['population_enrolled_children_male']) ? $sub['population_enrolled_children_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['population_enrolled_children_fem']) ? $sub['population_enrolled_children_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- Non-Enrolled SAC -->
                        <td>
                            <div class="total-value"><?php echo isset($sub['population_non_enrolled_children_total']) ? $sub['population_non_enrolled_children_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['population_non_enrolled_children_male']) ? $sub['population_non_enrolled_children_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['population_non_enrolled_children_fem']) ? $sub['population_non_enrolled_children_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- Total SAC -->
                        <td class="group-border-right">
                            <div class="total-value"><?php echo isset($sub['population_school_age_total']) ? $sub['population_school_age_total'] : '0'; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['population_school_age_male']) ? $sub['population_school_age_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['population_school_age_fem']) ? $sub['population_school_age_fem'] : '0'; ?>
                            </div>
                        </td>
                        
                        <!-- COVERAGE IVM -->
                        <td class="group-border-left">
                            <div class="total-value"><?php echo $ivm_treated; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['coverage_ivm_male']) ? $sub['coverage_ivm_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['coverage_ivm_fem']) ? $sub['coverage_ivm_fem'] : '0'; ?>
                            </div>
                        </td>
                        <td class="highlight"><?php echo number_format($ivm_coverage, 1); ?>%</td>
                        <td>
                            <div class="total-value"><?php echo $ivm_sae_total; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['coverage_sae_ivm_male']) ? $sub['coverage_sae_ivm_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['coverage_sae_ivm_fem']) ? $sub['coverage_sae_ivm_fem'] : '0'; ?>
                            </div>
                        </td>
                        <td class="highlight"><?php echo number_format($ivm_sae_percentage, 2); ?>%</td>
                        <td>
                            <div class="total-value"><?php echo $ivm_inked_total; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['coverage_inked_ivm_male']) ? $sub['coverage_inked_ivm_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['coverage_inked_ivm_fem']) ? $sub['coverage_inked_ivm_fem'] : '0'; ?>
                            </div>
                        </td>
                        <td class="highlight"><?php echo number_format($ivm_inked_percentage, 2); ?>%</td>
                        
                        <!-- COVERAGE ALB -->
                        <td>
                            <div class="total-value"><?php echo $alb_treated; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['coverage_alb_male']) ? $sub['coverage_alb_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['coverage_alb_fem']) ? $sub['coverage_alb_fem'] : '0'; ?>
                            </div>
                        </td>
                        <td class="highlight"><?php echo number_format($alb_coverage, 1); ?>%</td>
                        <td>
                            <div class="total-value"><?php echo $alb_sae_total; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['coverage_sae_alb_male']) ? $sub['coverage_sae_alb_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['coverage_sae_alb_fem']) ? $sub['coverage_sae_alb_fem'] : '0'; ?>
                            </div>
                        </td>
                        <td class="highlight"><?php echo number_format($alb_sae_percentage, 2); ?>%</td>
                        <td>
                            <div class="total-value"><?php echo $alb_inked_total; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['coverage_inked_alb_male']) ? $sub['coverage_inked_alb_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['coverage_inked_alb_fem']) ? $sub['coverage_inked_alb_fem'] : '0'; ?>
                            </div>
                        </td>
                        <td class="highlight"><?php echo number_format($alb_inked_percentage, 2); ?>%</td>
                        
                        <!-- COVERAGE PZQ -->
                        <td>
                            <div class="total-value"><?php echo $pzq_treated; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['coverage_pzq_male']) ? $sub['coverage_pzq_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['coverage_pzq_fem']) ? $sub['coverage_pzq_fem'] : '0'; ?>
                            </div>
                        </td>
                        <td class="highlight"><?php echo number_format($pzq_coverage, 1); ?>%</td>
                        <td>
                            <div class="total-value"><?php echo $pzq_sae_total; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['coverage_sae_pzq_male']) ? $sub['coverage_sae_pzq_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['coverage_sae_pzq_fem']) ? $sub['coverage_sae_pzq_fem'] : '0'; ?>
                            </div>
                        </td>
                        <td class="highlight"><?php echo number_format($pzq_sae_percentage, 2); ?>%</td>
                        <td>
                            <div class="total-value"><?php echo $pzq_inked_total; ?></div>
                            <div class="gender-data muted-text">
                                M: <?php echo isset($sub['coverage_inked_pzq_male']) ? $sub['coverage_inked_pzq_male'] : '0'; ?><br>
                                F: <?php echo isset($sub['coverage_inked_pzq_fem']) ? $sub['coverage_inked_pzq_fem'] : '0'; ?>
                            </div>
                        </td>
                        <td class="group-border-right highlight"><?php echo number_format($pzq_inked_percentage, 2); ?>%</td>
                        
                        <!-- MEDICINES IVM -->
                        <td class="group-border-left"><?php echo $ivm_opening; ?></td>
                        <td><?php echo $ivm_received; ?></td>
                        <td><?php echo $ivm_total; ?></td>
                        <td><?php echo isset($sub['medicines_ivm_used']) ? $sub['medicines_ivm_used'] : '0'; ?></td>
                        <td><?php echo isset($sub['medicines_ivm_damaged']) ? $sub['medicines_ivm_damaged'] : '0'; ?></td>
                        
                        <!-- MEDICINES PZQ -->
                        <td><?php echo $pzq_opening; ?></td>
                        <td><?php echo $pzq_received; ?></td>
                        <td><?php echo $pzq_total; ?></td>
                        <td><?php echo isset($sub['medicines_pzq_used']) ? $sub['medicines_pzq_used'] : '0'; ?></td>
                        <td><?php echo isset($sub['medicines_pzq_damaged']) ? $sub['medicines_pzq_damaged'] : '0'; ?></td>
                        
                        <!-- MEDICINES ALB -->
                        <td><?php echo $alb_opening; ?></td>
                        <td><?php echo $alb_received; ?></td>
                        <td><?php echo $alb_total; ?></td>
                        <td><?php echo isset($sub['medicines_alb_used']) ? $sub['medicines_alb_used'] : '0'; ?></td>
                        <td class="group-border-right"><?php echo isset($sub['medicines_alb_damaged']) ? $sub['medicines_alb_damaged'] : '0'; ?></td>
                    </tr>
                    <?php 
                        endforeach;
                    endif; 
                    ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="no-data">
            <div class="no-data-icon">📊</div>
            <h3>No submissions found</h3>
            <p>There are no submissions matching your filter criteria.</p>
            <a href="?" class="btn btn-primary">Clear Filters</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// JavaScript to handle region/district filtering
function updateDistricts(regionValue) {
    const districtSelect = document.getElementById('district');
    
    // Clear current options but keep "All Districts"
    districtSelect.innerHTML = '<option value="">All Districts</option>';
    
    // If no region selected, show all districts
    if (!regionValue) {
        <?php 
        if (!empty($allDistricts) && is_array($allDistricts)) {
            echo 'const allDistricts = ' . json_encode($allDistricts) . ';';
            echo 'if (allDistricts) {';
            echo '  allDistricts.forEach(district => {';
            echo '    districtSelect.innerHTML += `<option value="${district}">${district}</option>`;';
            echo '  });';
            echo '}';
        }
        ?>
    } else {
        // Show districts for selected province
        <?php 
        if (!empty($districtsByProvince) && is_array($districtsByProvince)) {
            echo 'const districtsByProvince = ' . json_encode($districtsByProvince) . ';';
            echo 'if (districtsByProvince && districtsByProvince[regionValue]) {';
            echo '  districtsByProvince[regionValue].forEach(district => {';
            echo '    let districtName = "";';
            echo '    if (typeof district === "object" && district !== null) {';
            echo '      districtName = district.district || district.name || JSON.stringify(district);';
            echo '    } else {';
            echo '      districtName = String(district);';
            echo '    }';
            echo '    if (districtName) {';
            echo '      districtSelect.innerHTML += `<option value="${districtName}">${districtName}</option>`;';
            echo '    }';
            echo '  });';
            echo '}';
        }
        ?>
    }
    
    // Restore previously selected district if any
    const currentDistrict = "<?php echo !empty($filters['current_district']) ? $filters['current_district'] : ''; ?>";
    if (currentDistrict) {
        districtSelect.value = currentDistrict;
    }
}

// Function to update available months based on selected year
function updateAvailableMonths() {
    const yearSelect = document.getElementById('year');
    const monthSelect = document.getElementById('month');
    const selectedYear = yearSelect.value;
    
    // Get all month options
    const allMonthOptions = Array.from(monthSelect.options);
    
    if (!selectedYear) {
        // If no year selected, show all months (enable all options)
        allMonthOptions.forEach(option => {
            option.style.display = '';
            option.disabled = false;
        });
        return;
    }
    
    // Get available months data from PHP
    <?php 
    // Pass monthsByYear to JavaScript
    if (!empty($monthsByYear)) {
        echo 'const monthsByYear = ' . json_encode($monthsByYear) . ';';
        echo 'const availableMonths = monthsByYear[selectedYear] || [];';
        
        // Show/hide month options
        echo 'allMonthOptions.forEach(option => {';
        echo '  if (option.value === "") {';
        echo '    // Always show "All Months" option';
        echo '    option.style.display = "";';
        echo '    option.disabled = false;';
        echo '  } else {';
        echo '    // Convert month value to number for comparison';
        echo '    const monthNum = parseInt(option.value);';
        echo '    // Check if this month is available for selected year';
        echo '    const isAvailable = availableMonths.length === 0 || availableMonths.some(m => parseInt(m) === monthNum);';
        echo '    if (!isAvailable) {';
        echo '      // Hide months not available for selected year';
        echo '      option.style.display = "none";';
        echo '      option.disabled = true;';
        echo '    } else {';
        echo '      // Show available months';
        echo '      option.style.display = "";';
        echo '      option.disabled = false;';
        echo '    }';
        echo '  }';
        echo '});';
        
        // Reset month selection if current month is not available for selected year
        echo 'const currentMonth = "' . (!empty($filters['current_month']) ? $filters['current_month'] : '') . '";';
        echo 'if (currentMonth && availableMonths.length > 0) {';
        echo '  const monthNum = parseInt(currentMonth);';
        echo '  const monthAvailable = availableMonths.some(m => parseInt(m) === monthNum);';
        echo '  if (!monthAvailable) {';
        echo '    monthSelect.value = "";';
        echo '  }';
        echo '}';
    } else {
        // If no months data, show all months
        echo 'allMonthOptions.forEach(option => {';
        echo '  option.style.display = "";';
        echo '  option.disabled = false;';
        echo '});';
    }
    ?>
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const regionSelect = document.getElementById('region');
    const yearSelect = document.getElementById('year');
    
    regionSelect.addEventListener('change', function() {
        updateDistricts(this.value);
    });
    
    yearSelect.addEventListener('change', function() {
        updateAvailableMonths();
    });
    
    // Initial calls
    updateDistricts(regionSelect.value);
    updateAvailableMonths();
});

// downloadin excell
function downloadExcel() {
    // Get current filter values
    const filters = {
        region: document.getElementById('region').value,
        district: document.getElementById('district').value,
        disease: document.getElementById('disease').value,
        year: document.getElementById('year').value,
        month: document.getElementById('month').value
    };
    
    // Build query string
    const queryParams = new URLSearchParams();
    Object.keys(filters).forEach(key => {
        if (filters[key]) {
            queryParams.append(key, filters[key]);
        }
    });
    
    // Add download flag
    queryParams.append('download', 'excel');
    
    // Check if we're on the right page
    let baseUrl = window.location.pathname;
    
    // If we're on the dashboard page, redirect to health_facilities_submissions
    if (baseUrl.includes('viewData') || baseUrl.includes('dashboard')) {
        baseUrl = baseUrl.replace(/viewData|dashboard.*/, 'health_facilities_submissions');
    }
    
    // Ensure baseUrl ends with correct controller method
    if (!baseUrl.includes('health_facilities_submissions')) {
        baseUrl = baseUrl.replace(/[^\/]*$/, 'health_facilities_submissions');
    }
    
    // Trigger download
    window.location.href = baseUrl + '?' + queryParams.toString();
}
</script>

<style>
    .dashboard-container {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 20px;
        background: #f8fafc;
        min-height: 100vh;
    }
    
    .dashboard-header {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }
    
    .dashboard-header h2 {
        margin: 0 0 20px 0;
        color: #1e293b;
        font-size: 24px;
        font-weight: 600;
    }
    
    .filter-section {
        background: #f1f5f9;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 25px;
    }
    
    .filter-group {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: flex-end;
    }
    
    .filter-item {
        flex: 1;
        min-width: 180px;
    }
    
    .filter-item label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #475569;
        font-size: 14px;
    }
    
    .filter-select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
        background: white;
        color: #334155;
        transition: border-color 0.3s;
    }
    
    .filter-select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .filter-buttons {
        display: flex;
        gap: 12px;
        margin-left: auto;
    }
    
    .btn {
        padding: 10px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
        white-space: nowrap;
    }
    
    .btn-primary {
        background: #3b82f6;
        color: white;
    }
    
    .btn-primary:hover {
        background: #2563eb;
    }
    
    .btn-secondary {
        background: #64748b;
        color: white;
    }
    
    .btn-secondary:hover {
        background: #475569;
    }
    
    .summary-cards {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 20px;
        margin-top: 25px;
    }
    
    .card {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-radius: 10px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        border-left: 4px solid #3b82f6;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    }
    
    .card-icon {
        font-size: 28px;
        background: #3b82f6;
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .card-content {
        flex: 1;
    }
    
    .card-value {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.2;
    }
    
    .card-label {
        font-size: 14px;
        color: #64748b;
        margin-top: 4px;
    }
    
    .data-table-container {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }
    
    .table-responsive {
        overflow-x: auto;
        max-height: 600px;
        overflow-y: auto;
    }
    
    .mda-data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        min-width: 2500px;
    }
    
    .mda-data-table th {
        background: #1e293b;
        color: white;
        padding: 10px 6px;
        text-align: center;
        font-weight: 600;
        border: 1px solid #334155;
        vertical-align: middle;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .mda-data-table td {
        padding: 8px 6px;
        border: 1px solid #e2e8f0;
        text-align: center;
        vertical-align: middle;
        line-height: 1.4;
    }
    
    /* Group styling with alternating colors */
    .group-header {
        background: #3b82f6;
        color: white;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
    }
    
    .group-statistics {
        background: #3b82f6;
    }
    
    .group-advocacy {
        background: #10b981;
    }
    
    .group-trainings {
        background: #8b5cf6;
    }
    
    .group-population {
        background: #f59e0b;
    }
    
    .group-coverage {
        background: #ef4444;
    }
    
    .group-medicines {
        background: #06b6d4;
    }
    
    .sub-group-header {
        background: rgba(255, 255, 255, 0.2);
        font-size: 11px;
        font-weight: 600;
    }
    
    /* Thick borders for group separation */
    .group-border-left {
        border-left: 3px solid #1e293b !important;
    }
    
    .group-border-right {
        border-right: 3px solid #1e293b !important;
    }
    
    /* Total value styling */
    .total-value {
        font-weight: 700;
        font-size: 12px;
        color: #1e293b;
        margin-bottom: 2px;
    }
    
    .gender-data {
        font-size: 10px;
        color: #64748b;
        line-height: 1.2;
    }
    
    /* Alternating row colors */
    .even-row {
        background-color: #ffffff;
    }
    
    .odd-row {
        background-color: #f8fafc;
    }
    
    .even-row:hover, .odd-row:hover {
        background-color: #f1f5f9;
    }
    
    /* Header row styling */
    .main-header-row th {
        font-size: 12px;
        padding: 12px 6px;
    }
    
    .sub-header-row td {
        background: rgba(30, 41, 59, 0.9);
        color: white;
        font-size: 11px;
        padding: 8px 4px;
    }
    
    .column-group-row th {
        font-size: 10px;
        padding: 8px 4px;
        background: #475569;
        font-weight: 600;
    }
    
    .column-header-row td {
        background: #64748b;
        padding: 6px 4px;
        font-size: 10px;
        color: white;
        font-weight: 600;
    }
    
    .gender-header-row td {
        background: #94a3b8;
        padding: 4px;
        font-size: 9px;
        color: rgba(255, 255, 255, 0.8);
    }
    
    .facility-name {
        font-weight: 600;
        font-size: 11px;
        color: #1e293b;
    }
    
    .facility-level {
        font-size: 9px;
        margin-top: 2px;
        color: #64748b;
    }
    
    .date-start {
        font-weight: 600;
        font-size: 11px;
        color: #1e293b;
    }
    
    .date-end {
        font-size: 9px;
        margin-top: 2px;
        color: #64748b;
    }
    
    .muted-text {
        color: #64748b;
        font-size: 9px;
        opacity: 0.8;
    }
    
    .highlight {
        font-weight: 700;
        color: #059669;
        background: #f0fdf4;
    }
    
    .no-data {
        text-align: center;
        padding: 60px 20px;
    }
    
    .no-data-icon {
        font-size: 60px;
        margin-bottom: 20px;
        opacity: 0.5;
    }
    
    .no-data h3 {
        margin: 0 0 10px 0;
        color: #1e293b;
    }
    
    .no-data p {
        color: #64748b;
        margin-bottom: 20px;
    }

    .download-card {
        border-left: 4px solid #059669 !important;
    }

    .download-card:hover {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        color: white !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 12px rgba(5, 150, 105, 0.3) !important;
    }

    .download-card:hover .card-icon {
        background: white !important;
        color: #059669 !important;
    }

    .download-card:hover .card-value,
    .download-card:hover .card-label {
        color: white !important;
    }
        
    /* Responsive Design */
    @media (max-width: 1400px) {
        .summary-cards {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (max-width: 1200px) {
        .filter-group {
            flex-direction: column;
            align-items: stretch;
        }
        
        .filter-buttons {
            margin-left: 0;
            justify-content: flex-end;
        }
        
        .summary-cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 15px;
        }
        
        .dashboard-header {
            padding: 15px;
        }
        
        .card {
            padding: 15px;
        }
        
        .card-icon {
            width: 40px;
            height: 40px;
            font-size: 20px;
        }
        
        .card-value {
            font-size: 22px;
        }
        
        .summary-cards {
            grid-template-columns: 1fr;
        }
    }
</style>