<?php
if (isset($province) && isset($district)):
?>
<div class="container mt-4">
    <h3 class="text-center mb-4">
        Submissions for <span class="text-primary"><?php echo htmlspecialchars($district); ?></span>, 
        <span class="text-success"><?php echo htmlspecialchars($province); ?></span>
    </h3>

    <div class="card shadow-sm p-4">
        <form method="get" action="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod" class="row g-3 align-items-end">
            <input type="hidden" name="province" value="<?php echo htmlspecialchars($province); ?>">
            <input type="hidden" name="district" value="<?php echo htmlspecialchars($district); ?>">

            <!-- Health Facility Dropdown -->
            <div class="col-md-4">
                <label for="hfacility" class="form-label fw-semibold">Health Facility</label>
                <select id="hfacility" name="facility_id" class="form-select" required onchange="this.form.submit()">
                    <option value="">-- Select Facility --</option>
                    <?php if (!empty($facilities)): ?>
                        <?php foreach ($facilities as $f): ?>
                            <option value="<?php echo (int)$f['id']; ?>"
                                <?php echo (isset($facility) && $facility['id'] == $f['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($f['hfacility_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <?php if (!empty($facility)): ?>
                <?php if (!empty($months) && !empty($years)): ?>
                    <!-- Month Dropdown -->
                    <div class="col-md-4">
                        <label for="month" class="form-label fw-semibold">Month</label>
                        <select id="month" name="month" class="form-select" required>
                            <option value="">-- Select Month --</option>
                            <?php foreach ($months as $m): ?>
                                <option value="<?php echo $m; ?>" <?php echo (isset($month) && $month == $m) ? 'selected' : ''; ?>>
                                    <?php echo $monthNames[$m]; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Year Dropdown -->
                    <div class="col-md-4">
                        <label for="year" class="form-label fw-semibold">Year</label>
                        <select id="year" name="year" class="form-select" required>
                            <option value="">-- Select Year --</option>
                            <?php foreach ($years as $y): ?>
                                <option value="<?php echo $y; ?>" <?php echo (isset($year) && $year == $y) ? 'selected' : ''; ?>>
                                    <?php echo $y; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary mt-3">View Data</button>
                    </div>
                <?php else: ?>
                    <!-- No submissions message -->
                    <div class="col-12 mt-3">
                        <p class="text-muted">No submissions yet for this facility.</p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </form>
    </div>
</div>

<style>
.card { border-radius: 15px; background-color: #ffffff; }
.form-label { color: #495057; }
.btn-primary:hover { background-color: #0056b3; border-color: #0056b3; }
@media (max-width: 768px) {
    .col-md-4 { flex: 0 0 100%; max-width: 100%; }
    .text-end { text-align: center !important; }
}
</style>

<?php else: ?>
<p class='text-center mt-4'>No district selected.</p>
<?php endif; ?>
