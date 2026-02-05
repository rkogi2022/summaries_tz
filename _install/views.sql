CREATE OR REPLACE VIEW hf_submissions_view AS
SELECT 
    -- Main facility information (from hfacility_general_data)
    gd.id,
    gd.disease,
    gd.hfacility_name,
    gd.ward,
    gd.district,
    gd.region,
    gd.facility_level,
    gd.registration_number,
    gd.mda_start_date,
    gd.mda_end_date,
    gd.created_at AS submitted_by,
    
    -- Statistics section (from hfacility_general_statistics)
    COALESCE(gs.number_of_villages, 0) AS statistics_number_of_villages,
    COALESCE(gs.number_of_hamlets, 0) AS statistics_number_of_hamlets,
    COALESCE(gs.number_of_households, 0) AS statistics_number_of_households,
    COALESCE(gs.number_of_primary_schools, 0) AS statistics_number_of_primary_schools,
    
    -- Advocacy section (from hfacility_advocacy)
    COALESCE(adv.villages_fem, 0) AS advocacy_villages_fem,
    COALESCE(adv.villages_male, 0) AS advocacy_villages_male,
    COALESCE(adv.villages_total, 0) AS advocacy_villages_total,
    COALESCE(adv.ward_fem, 0) AS advocacy_ward_fem,
    COALESCE(adv.ward_male, 0) AS advocacy_ward_male,
    COALESCE(adv.ward_total, 0) AS advocacy_ward_total,
    COALESCE(adv.councilors_fem, 0) AS advocacy_councilors_fem,
    COALESCE(adv.councilors_male, 0) AS advocacy_councilors_male,
    COALESCE(adv.councilors_total, 0) AS advocacy_councilors_total,
    COALESCE(adv.citizens_fem, 0) AS advocacy_citizens_fem,
    COALESCE(adv.citizens_male, 0) AS advocacy_citizens_male,
    COALESCE(adv.citizens_total, 0) AS advocacy_citizens_total,
    COALESCE(adv.total_fem, 0) AS advocacy_total_fem,
    COALESCE(adv.total_male, 0) AS advocacy_total_male,
    COALESCE(adv.total_total, 0) AS advocacy_total_total,
    COALESCE(adv.meetings_villages, 0) AS advocacy_meetings_villages,
    COALESCE(adv.meetings_ward, 0) AS advocacy_meetings_ward,
    COALESCE(adv.meetings_councilors, 0) AS advocacy_meetings_councilors,
    COALESCE(adv.meetings_citizens, 0) AS advocacy_meetings_citizens,
    COALESCE(adv.meetings_total, 0) AS advocacy_meetings_total,
    
    -- Trainings section (from hfacility_training)
    COALESCE(tr.frontline_hw_new_fem, 0) AS trainings_frontline_hw_new_fem,
    COALESCE(tr.frontline_hw_new_male, 0) AS trainings_frontline_hw_new_male,
    COALESCE(tr.frontline_hw_new_total, 0) AS trainings_frontline_hw_new_total,
    COALESCE(tr.frontline_hw_retrained_fem, 0) AS trainings_frontline_hw_retrained_fem,
    COALESCE(tr.frontline_hw_retrained_male, 0) AS trainings_frontline_hw_retrained_male,
    COALESCE(tr.frontline_hw_retrained_total, 0) AS trainings_frontline_hw_retrained_total,
    COALESCE(tr.teachers_new_fem, 0) AS trainings_teachers_new_fem,
    COALESCE(tr.teachers_new_male, 0) AS trainings_teachers_new_male,
    COALESCE(tr.teachers_new_total, 0) AS trainings_teachers_new_total,
    COALESCE(tr.teachers_retrained_fem, 0) AS trainings_teachers_retrained_fem,
    COALESCE(tr.teachers_retrained_male, 0) AS trainings_teachers_retrained_male,
    COALESCE(tr.teachers_retrained_total, 0) AS trainings_teachers_retrained_total,
    COALESCE(tr.drug_distributors_new_fem, 0) AS trainings_drug_distributors_new_fem,
    COALESCE(tr.drug_distributors_new_male, 0) AS trainings_drug_distributors_new_male,
    COALESCE(tr.drug_distributors_new_total, 0) AS trainings_drug_distributors_new_total,
    COALESCE(tr.drug_distributors_retrained_fem, 0) AS trainings_drug_distributors_retrained_fem,
    COALESCE(tr.drug_distributors_retrained_male, 0) AS trainings_drug_distributors_retrained_male,
    COALESCE(tr.drug_distributors_retrained_total, 0) AS trainings_drug_distributors_retrained_total,
    
    -- Population section (from hfacility_population)
    COALESCE(pop.total_population_fem, 0) AS population_total_fem,
    COALESCE(pop.total_population_male, 0) AS population_total_male,
    COALESCE(pop.total_population_total, 0) AS population_total_total,
    COALESCE(pop.children_0_5_fem, 0) AS population_children_0_5_fem,
    COALESCE(pop.children_0_5_male, 0) AS population_children_0_5_male,
    COALESCE(pop.children_0_5_total, 0) AS population_children_0_5_total,
    COALESCE(pop.enrolled_children_fem, 0) AS population_enrolled_children_fem,
    COALESCE(pop.enrolled_children_male, 0) AS population_enrolled_children_male,
    COALESCE(pop.enrolled_children_total, 0) AS population_enrolled_children_total,
    COALESCE(pop.non_enrolled_children_fem, 0) AS population_non_enrolled_children_fem,
    COALESCE(pop.non_enrolled_children_male, 0) AS population_non_enrolled_children_male,
    COALESCE(pop.non_enrolled_children_total, 0) AS population_non_enrolled_children_total,
    COALESCE(pop.school_age_total_fem, 0) AS population_school_age_fem,
    COALESCE(pop.school_age_total_male, 0) AS population_school_age_male,
    COALESCE(pop.school_age_total_total, 0) AS population_school_age_total,
    
    -- Coverage section (from hfacility_mda - renamed as coverage as requested)
    COALESCE(mda.ivm_fem, 0) AS coverage_ivm_fem,
    COALESCE(mda.ivm_male, 0) AS coverage_ivm_male,
    COALESCE(mda.ivm_total, 0) AS coverage_ivm_total,
    COALESCE(mda.alb_fem, 0) AS coverage_alb_fem,
    COALESCE(mda.alb_male, 0) AS coverage_alb_male,
    COALESCE(mda.alb_total, 0) AS coverage_alb_total,
    COALESCE(mda.pzq_fem, 0) AS coverage_pzq_fem,
    COALESCE(mda.pzq_male, 0) AS coverage_pzq_male,
    COALESCE(mda.pzq_total, 0) AS coverage_pzq_total,
    COALESCE(mda.sae_ivm_fem, 0) AS coverage_sae_ivm_fem,
    COALESCE(mda.sae_ivm_male, 0) AS coverage_sae_ivm_male,
    COALESCE(mda.sae_ivm_total, 0) AS coverage_sae_ivm_total,
    COALESCE(mda.sae_alb_fem, 0) AS coverage_sae_alb_fem,
    COALESCE(mda.sae_alb_male, 0) AS coverage_sae_alb_male,
    COALESCE(mda.sae_alb_total, 0) AS coverage_sae_alb_total,
    COALESCE(mda.sae_pzq_fem, 0) AS coverage_sae_pzq_fem,
    COALESCE(mda.sae_pzq_male, 0) AS coverage_sae_pzq_male,
    COALESCE(mda.sae_pzq_total, 0) AS coverage_sae_pzq_total,
    COALESCE(mda.inked_ivm_fem, 0) AS coverage_inked_ivm_fem,
    COALESCE(mda.inked_ivm_male, 0) AS coverage_inked_ivm_male,
    COALESCE(mda.inked_ivm_total, 0) AS coverage_inked_ivm_total,
    COALESCE(mda.inked_alb_fem, 0) AS coverage_inked_alb_fem,
    COALESCE(mda.inked_alb_male, 0) AS coverage_inked_alb_male,
    COALESCE(mda.inked_alb_total, 0) AS coverage_inked_alb_total,
    COALESCE(mda.inked_pzq_fem, 0) AS coverage_inked_pzq_fem,
    COALESCE(mda.inked_pzq_male, 0) AS coverage_inked_pzq_male,
    COALESCE(mda.inked_pzq_total, 0) AS coverage_inked_pzq_total,
    
    -- Medicines section (from hfacility_drugs)
    COALESCE(drg.ivm_opening, 0) AS medicines_ivm_opening,
    COALESCE(drg.alb_opening, 0) AS medicines_alb_opening,
    COALESCE(drg.pzq_opening, 0) AS medicines_pzq_opening,
    COALESCE(drg.ivm_received, 0) AS medicines_ivm_received,
    COALESCE(drg.alb_received, 0) AS medicines_alb_received,
    COALESCE(drg.pzq_received, 0) AS medicines_pzq_received,
    COALESCE(drg.ivm_used, 0) AS medicines_ivm_used,
    COALESCE(drg.alb_used, 0) AS medicines_alb_used,
    COALESCE(drg.pzq_used, 0) AS medicines_pzq_used,
    COALESCE(drg.ivm_damaged, 0) AS medicines_ivm_damaged,
    COALESCE(drg.alb_damaged, 0) AS medicines_alb_damaged,
    COALESCE(drg.pzq_damaged, 0) AS medicines_pzq_damaged
    
FROM hfacility_general_data gd
LEFT JOIN hfacility_general_statistics gs ON gd.id = gs.hfacility_id
LEFT JOIN hfacility_advocacy adv ON gd.id = adv.hfacility_id
LEFT JOIN hfacility_training tr ON gd.id = tr.hfacility_id
LEFT JOIN hfacility_population pop ON gd.id = pop.hfacility_id
LEFT JOIN hfacility_mda mda ON gd.id = mda.hfacility_id
LEFT JOIN hfacility_drugs drg ON gd.id = drg.hfacility_id
ORDER BY gd.created_at DESC, gd.hfacility_name;


//examples of uses
-- Get all submissions
SELECT * FROM hf_submissions_view;

-- Get submissions for a specific disease
SELECT * FROM hf_submissions_view WHERE disease = 'LF';

-- Get submissions by region
SELECT region, COUNT(*) as total_submissions 
FROM hf_submissions_view 
GROUP BY region;

-- Get specific columns
SELECT 
    hfacility_name,
    district,
    region,
    statistics_number_of_villages,
    population_total_total,
    coverage_ivm_total,
    medicines_ivm_used
FROM hf_submissions_view;

-- Check for incomplete submissions (where some sections might be missing)
SELECT * FROM hf_submissions_view 
WHERE statistics_number_of_villages = 0 
   OR population_total_total = 0;
