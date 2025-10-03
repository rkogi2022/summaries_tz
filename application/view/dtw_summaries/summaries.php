<style>
    .province-cards {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .province-cards .card {
        border-radius: 15px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        background-color: #f4f6f8;
        min-height: 150px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 1rem;
        text-align: center;
    }

    .province-cards .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 18px rgba(0, 0, 0, 0.15);
    }

    .province-cards h5 {
        font-weight: 600;
        font-size: 1.2rem;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .district-dropdown {
        margin-top: 1rem;
        display: none; /* hidden until card clicked */
        width: 100%;
    }
</style>

<div class="container mt-4">
    <h2 class="mb-4 text-center">HEALTH FACILITY DATA SUBMISSIONS BY REGION</h2>

    <div class="province-cards">
        <?php if (!empty($provinces)): ?>
            <?php foreach ($provinces as $province): ?>
                <div class="card shadow-sm" onclick="toggleDropdown('<?php echo md5($province['province']); ?>')">
                    <h5><?php echo htmlspecialchars($province['province']); ?></h5>

                    <!-- Dropdown (hidden until card is clicked) -->
                    <div id="dropdown-<?php echo md5($province['province']); ?>" class="district-dropdown">
                    <form method="get" action="<?php echo URL; ?>healthfacility/selectFacilityAndPeriod">
                        <input type="hidden" name="province" value="<?php echo htmlspecialchars($province['province']); ?>">
                        <select name="district" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Select District --</option>
                            <?php if (!empty($districtsByProvince[$province['province']])): ?>
                                <?php foreach ($districtsByProvince[$province['province']] as $district): ?>
                                    <option value="<?php echo htmlspecialchars($district['district']); ?>">
                                        <?php echo htmlspecialchars($district['district']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-warning w-100">
                No provinces found.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function toggleDropdown(id) {
        let dropdown = document.getElementById("dropdown-" + id);

        // Hide all other dropdowns first
        document.querySelectorAll(".district-dropdown").forEach(el => el.style.display = "none");

        // Toggle selected one
        dropdown.style.display = "block";
    }
</script>
