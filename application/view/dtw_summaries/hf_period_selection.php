<?php
if (isset($province) && isset($district)):
    $formattedProvince = ucwords(strtolower($province));
?>
<div class="container mt-4 px-lg-4 px-md-3">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <h3 class="text-center mb-4 px-2" style="color: #20253a; font-weight: 600;">
                Submissions for <span class="text-primary" style="color: #05545a !important;"><?php echo htmlspecialchars($district); ?></span>, 
                <span class="text-success" style="color: #ff1493 !important;"><?php echo htmlspecialchars($formattedProvince); ?></span>
            </h3>

            <div class="card wizard-card shadow-lg mx-auto">
                <div class="card-header py-4 text-center" style="background-color: #20253a;">
                    <h4 class="mb-0 text-white">Select Submission Data</h4>
                </div>
                
                <div class="card-body p-lg-5 p-md-4 p-3" style="background-color: #ecfafb;">
                    <!-- Wizard Progress Steps -->
                    <div class="wizard-progress mb-5 px-lg-4 px-md-3 mx-auto" style="max-width: 700px;">
                        <div class="steps justify-content-center">
                            <div class="step step-1 <?php echo (isset($facility)) ? 'completed' : 'active'; ?>">
                                <div class="step-circle">
                                    <span class="step-number">1</span>
                                </div>
                                <span class="step-title">Choose Facility</span>
                            </div>
                            <div class="step-connector <?php echo (isset($facility)) ? 'active' : ''; ?>"></div>
                            <div class="step step-2 <?php echo (isset($year)) ? 'completed' : (isset($facility) ? 'active' : ''); ?>">
                                <div class="step-circle">
                                    <span class="step-number">2</span>
                                </div>
                                <span class="step-title">Select Year</span>
                            </div>
                            <div class="step-connector <?php echo (isset($year)) ? 'active' : ''; ?>"></div>
                            <div class="step step-3 <?php echo (isset($month)) ? 'completed active' : ''; ?>">
                                <div class="step-circle">
                                    <span class="step-number">3</span>
                                </div>
                                <span class="step-title">Select Month</span>
                            </div>
                        </div>
                    </div>

                    <!-- Step 1: Health Facility Selection - ONLY SHOWS WHEN NO FACILITY SELECTED -->
                    <?php if (!isset($facility)): ?>
                    <div class="px-lg-4 px-md-3 px-2 mx-auto" style="max-width: 700px;">
                        <form method="get" action="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod" id="step1Form" class="needs-validation" novalidate>
                            <input type="hidden" name="province" value="<?php echo htmlspecialchars($province); ?>">
                            <input type="hidden" name="district" value="<?php echo htmlspecialchars($district); ?>">
                            
                            <div class="step-card">
                                <div class="step-header text-center" style="background-color: #d5f4f7; border-color: #05545a;">
                                    <h5 class="mb-0" style="color: #05545a;">
                                        <i class="bi bi-hospital me-2"></i> Step 1: Select Health Facility
                                    </h5>
                                </div>
                                <div class="step-body p-lg-4 p-md-3 p-3">
                                    <p class="text-muted mb-4 text-center">Choose the health facility from the dropdown below to view its submission records.</p>
                                    
                                    <div class="form-group mb-4">
                                        <label for="hfacility" class="form-label fw-semibold mb-3 text-center d-block" style="color: #05545a; font-size: 1.05rem;">Health Facility</label>
                                        <select id="hfacility" name="facility_id" class="form-select form-select-lg text-center" required 
                                                style="border-color: #05545a; border-width: 2px; padding: 12px 16px; font-size: 1rem;">
                                            <option value="" class="text-center">-- Select Facility --</option>
                                            <?php if (!empty($facilities)): ?>
                                                <?php foreach ($facilities as $f): ?>
                                                    <option value="<?php echo (int)$f['id']; ?>" class="text-center">
                                                        <?php echo htmlspecialchars($f['hfacility_name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <div class="invalid-feedback mt-2 text-center" style="font-size: 0.95rem;">
                                            <i class="bi bi-exclamation-circle me-1"></i> Please select a health facility to continue.
                                        </div>
                                    </div>
                                    
                                    <div class="step-actions mt-4 pt-3 text-center">
                                        <button type="submit" class="btn btn-next btn-lg px-4 py-3" 
                                                style="background: linear-gradient(135deg, #ff69b4 0%, #ff1493 100%); border: none; color: white; font-weight: 600; min-width: 250px;">
                                            <i class="bi bi-arrow-right-circle me-2"></i> Continue to Year Selection
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>

                    <!-- Step 2: Year Selection - ONLY SHOWS WHEN FACILITY SELECTED BUT NO YEAR -->
                    <?php if (isset($facility) && !isset($year)): ?>
                    <div class="px-lg-4 px-md-3 px-2 mx-auto" style="max-width: 700px;">
                        <form method="get" action="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod" id="step2Form" class="needs-validation" novalidate>
                            <input type="hidden" name="province" value="<?php echo htmlspecialchars($province); ?>">
                            <input type="hidden" name="district" value="<?php echo htmlspecialchars($district); ?>">
                            <input type="hidden" name="facility_id" value="<?php echo (int)$facility['id']; ?>">
                            
                            <div class="step-card">
                                <div class="step-header text-center" style="background-color: #d5f4f7; border-color: #05545a;">
                                    <h5 class="mb-0" style="color: #05545a;">
                                        <i class="bi bi-calendar me-2"></i> Step 2: Select Year
                                    </h5>
                                </div>
                                <div class="step-body p-lg-4 p-md-3 p-3">
                                    <?php if (!empty($years)): ?>
                                        <div class="facility-info mb-4 p-3 rounded text-center" style="background-color: #f0f9ff; border-left: 4px solid #05545a; max-width: 500px; margin: 0 auto;">
                                            <p class="mb-1" style="color: #05545a; font-weight: 600;">
                                                <i class="bi bi-check-circle me-2"></i> Selected Facility:
                                            </p>
                                            <p class="mb-0" style="color: #20253a; font-size: 1.1rem;">
                                                <strong><?php echo htmlspecialchars($facility['hfacility_name']); ?></strong>
                                            </p>
                                        </div>
                                        
                                        <p class="text-muted mb-4 text-center">Choose the year for the submission data.</p>
                                        
                                        <div class="form-group mb-4">
                                            <label for="year" class="form-label fw-semibold mb-3 text-center d-block" style="color: #05545a; font-size: 1.05rem;">Select Year</label>
                                            <select id="year" name="year" class="form-select form-select-lg text-center" required 
                                                    style="border-color: #05545a; border-width: 2px; padding: 12px 16px; font-size: 1rem; max-width: 300px; margin: 0 auto;">
                                                <option value="" class="text-center">-- Select Year --</option>
                                                <?php foreach ($years as $y): ?>
                                                    <option value="<?php echo $y; ?>" class="text-center">
                                                        <?php echo $y; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="invalid-feedback mt-2 text-center" style="font-size: 0.95rem;">
                                                <i class="bi bi-exclamation-circle me-1"></i> Please select a year to continue.
                                            </div>
                                        </div>
                                        
                                        <div class="step-actions mt-4 pt-3 d-flex justify-content-center gap-3">
                                            <a href="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod?province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>" 
                                               class="btn btn-back btn-lg px-4 py-3"
                                               style="background-color: #20253a; border-color: #20253a; color: white; font-weight: 600;">
                                                <i class="bi bi-arrow-left-circle me-2"></i> Change Facility
                                            </a>
                                            <button type="submit" class="btn btn-next btn-lg px-4 py-3"
                                                    style="background: linear-gradient(135deg, #ff69b4 0%, #ff1493 100%); border: none; color: white; font-weight: 600;">
                                                <i class="bi bi-arrow-right-circle me-2"></i> Continue
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <!-- No records warning -->
                                        <div class="no-records-warning text-center py-5">
                                            <div class="warning-icon mb-4">
                                                <div style="width: 80px; height: 80px; background-color: #fff3cd; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; border: 4px solid #ffc107;">
                                                    <i class="bi bi-exclamation-triangle" style="font-size: 2.5rem; color: #856404;"></i>
                                                </div>
                                            </div>
                                            
                                            <h5 class="mb-3" style="color: #856404;">No Submission Records Found</h5>
                                            
                                            <div class="alert alert-warning mb-4 mx-auto text-start" style="max-width: 600px; background-color: #fff3cd; border-color: #ffc107; color: #856404; font-size: 1rem;">
                                                <div class="d-flex align-items-start">
                                                    <i class="bi bi-info-circle me-3 mt-1" style="font-size: 1.2rem;"></i>
                                                    <div>
                                                        <p class="mb-1"><strong>No submission records exist for:</strong></p>
                                                        <p class="mb-2" style="font-size: 1.1rem; color: #20253a;">
                                                            <strong><?php echo htmlspecialchars($facility['hfacility_name']); ?></strong>
                                                        </p>
                                                        <p class="mb-0">This facility has not submitted any data yet. Please try selecting a different facility.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="step-actions mt-4">
                                                <a href="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod?province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>" 
                                                   class="btn btn-back btn-lg px-4 py-3"
                                                   style="background-color: #20253a; border-color: #20253a; color: white; font-weight: 600; min-width: 250px;">
                                                    <i class="bi bi-arrow-left-circle me-2"></i> Select Different Facility
                                                </a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>

                    <!-- Step 3: Month Selection - ONLY SHOWS WHEN YEAR SELECTED BUT NO MONTH -->
                    <?php if (isset($facility) && isset($year) && !isset($month)): ?>
                    <div class="px-lg-4 px-md-3 px-2 mx-auto" style="max-width: 700px;">
                        <form method="get" action="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod" id="step3Form" class="needs-validation" novalidate>
                            <input type="hidden" name="province" value="<?php echo htmlspecialchars($province); ?>">
                            <input type="hidden" name="district" value="<?php echo htmlspecialchars($district); ?>">
                            <input type="hidden" name="facility_id" value="<?php echo (int)$facility['id']; ?>">
                            <input type="hidden" name="year" value="<?php echo htmlspecialchars($year); ?>">
                            
                            <div class="step-card">
                                <div class="step-header text-center" style="background-color: #d5f4f7; border-color: #05545a;">
                                    <h5 class="mb-0" style="color: #05545a;">
                                        <i class="bi bi-calendar-month me-2"></i> Step 3: Select Month
                                    </h5>
                                </div>
                                <div class="step-body p-lg-4 p-md-3 p-3">
                                    <div class="selection-summary mb-4 text-center">
                                        <div class="row g-3 justify-content-center">
                                            <div class="col-md-5">
                                                <div class="selected-item p-3 rounded" style="background-color: #f0f9ff; border: 2px solid #d5f4f7;">
                                                    <p class="mb-1 small text-muted">Selected Facility:</p>
                                                    <p class="mb-0" style="color: #05545a; font-weight: 600; font-size: 1.05rem;">
                                                        <i class="bi bi-hospital me-2"></i><?php echo htmlspecialchars($facility['hfacility_name']); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="selected-item p-3 rounded" style="background-color: #f0f9ff; border: 2px solid #d5f4f7;">
                                                    <p class="mb-1 small text-muted">Selected Year:</p>
                                                    <p class="mb-0" style="color: #05545a; font-weight: 600; font-size: 1.05rem;">
                                                        <i class="bi bi-calendar me-2"></i><?php echo htmlspecialchars($year); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php if (!empty($months)): ?>
                                        <p class="text-muted mb-4 text-center">Choose the month for the submission data.</p>
                                        
                                        <div class="form-group mb-4 text-center">
                                            <label for="month" class="form-label fw-semibold mb-3 d-block" style="color: #05545a; font-size: 1.05rem;">Select Month</label>
                                            <select id="month" name="month" class="form-select form-select-lg text-center" required 
                                                    style="border-color: #05545a; border-width: 2px; padding: 12px 16px; font-size: 1rem; max-width: 300px; margin: 0 auto;">
                                                <option value="" class="text-center">-- Select Month --</option>
                                                <?php foreach ($months as $m): ?>
                                                    <option value="<?php echo $m; ?>" class="text-center">
                                                        <?php echo $monthNames[$m]; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="invalid-feedback mt-2 text-center" style="font-size: 0.95rem;">
                                                <i class="bi bi-exclamation-circle me-1"></i> Please select a month to view data.
                                            </div>
                                        </div>
                                        
                                        <div class="step-actions mt-4 pt-3 d-flex justify-content-center gap-3">
                                            <a href="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod?province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&facility_id=<?php echo (int)$facility['id']; ?>" 
                                               class="btn btn-back btn-lg px-4 py-3"
                                               style="background-color: #20253a; border-color: #20253a; color: white; font-weight: 600;">
                                                <i class="bi bi-arrow-left-circle me-2"></i> Change Year
                                            </a>
                                            <button type="submit" class="btn btn-submit btn-lg px-4 py-3"
                                                    style="background: linear-gradient(135deg, #05545a 0%, #0a7c8c 100%); border: none; color: white; font-weight: 600;">
                                                <i class="bi bi-eye me-2"></i> View Data
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <!-- No months warning -->
                                        <div class="no-months-warning text-center py-5">
                                            <div class="warning-icon mb-4">
                                                <div style="width: 80px; height: 80px; background-color: #fff3cd; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; border: 4px solid #ffc107;">
                                                    <i class="bi bi-calendar-x" style="font-size: 2.5rem; color: #856404;"></i>
                                                </div>
                                            </div>
                                            
                                            <h5 class="mb-3" style="color: #856404;">No Months Available</h5>
                                            
                                            <div class="alert alert-warning mb-4 mx-auto text-start" style="max-width: 600px; background-color: #fff3cd; border-color: #ffc107; color: #856404; font-size: 1rem;">
                                                <div class="d-flex align-items-start">
                                                    <i class="bi bi-info-circle me-3 mt-1" style="font-size: 1.2rem;"></i>
                                                    <div>
                                                        <p class="mb-1"><strong>No submission months found for:</strong></p>
                                                        <div class="mb-3">
                                                            <p class="mb-1" style="color: #20253a;">
                                                                <strong><?php echo htmlspecialchars($facility['hfacility_name']); ?></strong>
                                                            </p>
                                                            <p class="mb-0" style="color: #20253a;">
                                                                Year: <strong><?php echo htmlspecialchars($year); ?></strong>
                                                            </p>
                                                        </div>
                                                        <p class="mb-0">No monthly submission data exists for this facility in the selected year.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="step-actions mt-4 d-flex justify-content-center gap-3">
                                                <a href="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod?province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&facility_id=<?php echo (int)$facility['id']; ?>" 
                                                   class="btn btn-back btn-lg px-4 py-3"
                                                   style="background-color: #20253a; border-color: #20253a; color: white; font-weight: 600;">
                                                    <i class="bi bi-calendar me-2"></i> Change Year
                                                </a>
                                                <a href="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod?province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>" 
                                                   class="btn btn-back btn-lg px-4 py-3"
                                                   style="background-color: #6c757d; border-color: #6c757d; color: white; font-weight: 600;">
                                                    <i class="bi bi-hospital me-2"></i> Change Facility
                                                </a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>

                    <!-- Results View - Shows when all steps completed -->
                    <?php if (isset($facility) && isset($year) && isset($month)): ?>
                    <div class="px-lg-4 px-md-3 px-2 mx-auto" style="max-width: 700px;">
                        <div class="step-card">
                            <div class="step-header text-center" style="background-color: #d5f4f7; border-color: #05545a;">
                                <h5 class="mb-0" style="color: #05545a;">
                                    <i class="bi bi-check-circle me-2"></i> Selection Complete
                                </h5>
                            </div>
                            <div class="step-body p-lg-4 p-md-3 p-3 text-center">
                                <div class="alert alert-success mb-4 mx-auto" style="background-color: #d1e7dd; border-color: #badbcc; color: #0f5132; border-left: 4px solid #198754; max-width: 600px;">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-check-circle-fill me-3" style="font-size: 1.5rem;"></i>
                                        <div class="text-start">
                                            <h6 class="mb-1">Selection Complete!</h6>
                                            <p class="mb-0">You can now view the submission data for the selected criteria.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="selected-options mb-4">
                                    <h6 class="mb-3" style="color: #05545a;">Selected Criteria:</h6>
                                    <div class="row g-3 justify-content-center">
                                        <div class="col-md-4">
                                            <div class="option-card p-3 rounded text-center" style="background-color: #f8f9fa; border: 2px solid #d5f4f7; border-radius: 10px; height: 100%;">
                                                <div class="mb-3">
                                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #05545a 0%, #0a7c8c 100%); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                                                        <i class="bi bi-hospital text-white fs-5"></i>
                                                    </div>
                                                </div>
                                                <p class="mb-1 small text-muted">Facility</p>
                                                <p class="mb-0 fw-semibold" style="color: #20253a;"><?php echo htmlspecialchars($facility['hfacility_name']); ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="option-card p-3 rounded text-center" style="background-color: #f8f9fa; border: 2px solid #d5f4f7; border-radius: 10px; height: 100%;">
                                                <div class="mb-3">
                                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #05545a 0%, #0a7c8c 100%); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                                                        <i class="bi bi-calendar text-white fs-5"></i>
                                                    </div>
                                                </div>
                                                <p class="mb-1 small text-muted">Year</p>
                                                <p class="mb-0 fw-semibold" style="color: #20253a;"><?php echo htmlspecialchars($year); ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="option-card p-3 rounded text-center" style="background-color: #f8f9fa; border: 2px solid #d5f4f7; border-radius: 10px; height: 100%;">
                                                <div class="mb-3">
                                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #05545a 0%, #0a7c8c 100%); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                                                        <i class="bi bi-calendar-month text-white fs-5"></i>
                                                    </div>
                                                </div>
                                                <p class="mb-1 small text-muted">Month</p>
                                                <p class="mb-0 fw-semibold" style="color: #20253a;"><?php echo $monthNames[$month]; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="step-actions mt-4 pt-3 d-flex justify-content-center gap-3">
                                    <a href="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod?province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>" 
                                       class="btn btn-back btn-lg px-4 py-3"
                                       style="background-color: #20253a; border-color: #20253a; color: white; font-weight: 600;">
                                        <i class="bi bi-arrow-repeat me-2"></i> Start Over
                                    </a>
                                    <a href="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod?province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&facility_id=<?php echo (int)$facility['id']; ?>&year=<?php echo urlencode($year); ?>&month=<?php echo urlencode($month); ?>" 
                                       class="btn btn-submit btn-lg px-4 py-3"
                                       style="background: linear-gradient(135deg, #05545a 0%, #0a7c8c 100%); border: none; color: white; font-weight: 600;">
                                        <i class="bi bi-eye me-2"></i> View Data
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.wizard-card {
    border-radius: 15px;
    border: 2px solid #20253a;
    overflow: hidden;
    width: 100%;
}

.wizard-progress {
    position: relative;
    padding: 20px 0;
}

.steps {
    display: flex;
    align-items: center;
    position: relative;
}

/* Ensure steps don't stretch too wide on large screens */
.steps .step {
    flex: 0 1 auto;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
    min-width: 100px;
}

.step-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    transition: all 0.3s ease;
    border: 2px solid #d5f4f7;
    background-color: #f8f9fa;
    color: #6c757d;
}

.step.active .step-circle {
    background: linear-gradient(135deg, #ff69b4 0%, #ff1493 100%);
    border-color: #ff69b4;
    color: white;
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(255, 105, 180, 0.3);
}

.step.completed .step-circle {
    background: linear-gradient(135deg, #05545a 0%, #0a7c8c 100%);
    border-color: #05545a;
    color: white;
    box-shadow: 0 4px 12px rgba(5, 84, 90, 0.2);
}

.step-number {
    font-size: 1.1rem;
    font-weight: bold;
}

.step-title {
    font-weight: 600;
    color: #6c757d;
    font-size: 0.95rem;
    text-align: center;
    margin-top: 8px;
    white-space: nowrap;
}

.step.active .step-title {
    color: #ff1493;
    font-weight: 700;
}

.step.completed .step-title {
    color: #05545a;
    font-weight: 600;
}

.step-connector {
    flex: 1;
    min-width: 60px;
    max-width: 100px;
    height: 3px;
    background-color: #d5f4f7;
    margin: 0 10px;
    position: relative;
    top: -15px;
}

.step-connector.active {
    background: linear-gradient(90deg, #05545a 0%, #0a7c8c 100%);
}

.step-card {
    background: white;
    border-radius: 12px;
    border: 2px solid #d5f4f7;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(5, 84, 90, 0.1);
}

.step-header {
    padding: 1.5rem 2rem;
    border-bottom: 2px solid;
}

.step-body {
    padding: 2rem;
}

.form-select-lg {
    padding: 14px 18px !important;
    border-radius: 10px !important;
    font-size: 1.05rem !important;
    transition: all 0.3s ease !important;
}

.form-select-lg.text-center {
    text-align: center;
}

.form-select-lg.text-center option {
    text-align: center;
}

.form-select-lg:focus {
    box-shadow: 0 0 0 0.3rem rgba(5, 84, 90, 0.2) !important;
    border-color: #05545a !important;
}

.btn-next, .btn-submit, .btn-back {
    padding: 0.85rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    font-size: 1.05rem;
    transition: all 0.3s ease;
    border: none;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.btn-next:hover, .btn-submit:hover, .btn-back:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    text-decoration: none;
}

.btn-next:hover {
    background: linear-gradient(135deg, #ff4da6 0%, #e60073 100%) !important;
    color: white !important;
}

.btn-submit:hover {
    background: linear-gradient(135deg, #044449 0%, #076b74 100%) !important;
    color: white !important;
}

.btn-back:hover {
    background-color: #14182d !important;
    border-color: #14182d !important;
    color: white !important;
}

.alert {
    border-radius: 10px;
    padding: 1.25rem 1.5rem;
    border-left: 4px solid;
}

.invalid-feedback {
    color: #ff1493;
    font-size: 0.95rem;
    margin-top: 0.5rem;
    padding-left: 5px;
}

.is-invalid {
    border-color: #ff1493 !important;
}

.is-valid {
    border-color: #05545a !important;
}

.selected-options {
    margin-top: 1.5rem;
}

.option-card {
    height: 100%;
    transition: all 0.3s ease;
}

.option-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(5, 84, 90, 0.15);
    border-color: #05545a !important;
}

.facility-info {
    border-radius: 10px;
}

.no-records-warning, .no-months-warning {
    padding: 20px 0;
}

/* Center alignment utilities */
.text-center {
    text-align: center !important;
}

.d-block {
    display: block !important;
}

.mx-auto {
    margin-left: auto !important;
    margin-right: auto !important;
}

.justify-content-center {
    justify-content: center !important;
}

@media (max-width: 768px) {
    .steps {
        flex-direction: column;
        align-items: center;
        gap: 25px;
    }
    
    .step {
        flex-direction: row;
        width: 100%;
        max-width: 300px;
        align-items: center;
        text-align: left;
    }
    
    .step-circle {
        margin-bottom: 0;
        margin-right: 15px;
        width: 45px;
        height: 45px;
        flex-shrink: 0;
    }
    
    .step-title {
        margin-top: 0;
        text-align: left;
        flex: 1;
        font-size: 0.9rem;
        white-space: normal;
    }
    
    .step-connector {
        display: none;
    }
    
    .step-body {
        padding: 1.5rem;
    }
    
    .selected-options .row {
        flex-direction: column;
        gap: 15px;
    }
    
    .selected-options .col-md-4 {
        width: 100%;
        max-width: 300px;
        margin: 0 auto;
    }
    
    .btn-lg {
        padding: 0.75rem 1.5rem !important;
        font-size: 1rem !important;
    }
    
    .step-actions.d-flex {
        flex-direction: column;
        gap: 15px;
    }
    
    .step-actions .btn {
        width: 100%;
        max-width: 300px;
        margin: 5px auto;
    }
    
    .step-actions.d-flex.justify-content-between,
    .step-actions.d-flex.justify-content-center {
        flex-direction: column;
    }
    
    .step-actions.d-flex.justify-content-between .btn,
    .step-actions.d-flex.justify-content-center .btn {
        width: 100%;
        max-width: 300px;
        margin-bottom: 15px;
    }
}

@media (max-width: 576px) {
    .card-body {
        padding: 1.5rem !important;
    }
    
    .step-header {
        padding: 1.25rem 1.5rem;
    }
    
    .step-body {
        padding: 1.25rem;
    }
    
    .form-select-lg {
        padding: 12px 16px !important;
        font-size: 1rem !important;
    }
    
    .container {
        padding-left: 15px;
        padding-right: 15px;
    }
}
</style>

<script>
//validation to forms
document.addEventListener('DOMContentLoaded', function() {
    // Add validation to all forms
    const forms = document.querySelectorAll('.needs-validation');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                
                // Scroll to first invalid element
                const firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
            form.classList.add('was-validated');
        });
    });
    
    // Add validation styling to selects
    document.querySelectorAll('select').forEach(select => {
        select.addEventListener('change', function() {
            if (this.value) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });
        
        // Trigger validation on page load if there's a value
        if (select.value) {
            select.classList.add('is-valid');
        }
    });
});
</script>

<?php else: ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="alert alert-info text-center mx-auto" style="padding: 2.5rem; border-radius: 15px; background-color: #d5f4f7; border: 2px solid #05545a; color: #05545a;">
                <i class="bi bi-info-circle" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                <h5 class="mb-3">No District Selected</h5>
                <p class="mb-0">Please select a district from the previous page to view submission data.</p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>