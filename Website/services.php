<?php
require_once 'functions.php';

// Data is now managed here instead of a text file to remove file-based database dependency.
$allServices = [
    ["Id" => 1, "Name" => "Ma’edet El Rahman", "Description" => "Organizing free iftar tables during Ramadan to serve daily meals for families in need."],
    ["Id" => 2, "Name" => "Orphan’s Day Celebration", "Description" => "We organize special events for orphans filled with joy, games, and gifts to bring happiness and a sense of belonging."],
    ["Id" => 3, "Name" => "Ramadan Food Boxes", "Description" => "During Ramadan, we distribute essential food boxes to families, helping them prepare their daily meals with ease."],
    ["Id" => 4, "Name" => "Mother’s Day Celebration", "Description" => "We honor mothers with gifts and gatherings to appreciate their efforts and spread love and gratitude in the community."],
    ["Id" => 5, "Name" => "Paying Debts for the Needy", "Description" => "Our initiative helps families and individuals who are unable to repay their debts, relieving them from financial burdens."],
    ["Id" => 6, "Name" => "Meat Distribution", "Description" => "Each Eid Al-Adha, we distribute fresh sacrificial meat to underprivileged families across various regions of Egypt."],
    ["Id" => 7, "Name" => "Prosthetic Limbs Support", "Description" => "We provide artificial limbs and medical support to amputees, helping them regain independence and confidence."],
    ["Id" => 8, "Name" => "Water Connection Projects", "Description" => "We work to supply clean and safe water to families in rural and underserved areas, improving their health and living conditions."],
    ["Id" => 9, "Name" => "Distribution of Blankets", "Description" => "We distribute blankets and winter supplies to protect families from the cold during harsh winter months."],
    ["Id" => 10, "Name" => "Bride Preparation Support", "Description" => "We assist brides from low-income families by providing essential home furnishings and wedding needs."],
    ["Id" => 11, "Name" => "Home Renovation in Upper Egypt", "Description" => "We repair and rebuild homes for families living in poor conditions across Upper Egypt villages."],
    ["Id" => 12, "Name" => "Water Purification Stations", "Description" => "We establish purification stations to provide clean, filtered water to rural communities lacking access to safe drinking water."],
    ["Id" => 13, "Name" => "Hearing Aid Installation for Children", "Description" => "We provide hearing aids and medical support to children with hearing difficulties, helping them reconnect in their communities."],
    ["Id" => 14, "Name" => "Cancer Patient Care", "Description" => "We offer support to cancer patients through treatment assistance and regular medical checkups to ease their journey toward recovery."],
    ["Id" => 15, "Name" => "Dialysis Unit Support", "Description" => "We fund and equip dialysis units to ensure that patients with kidney failure receive the necessary treatment in a safe environment."],
];

pageHead(
    'Our Services - Al Mesbah Al Modie Foundation',
    'Explore the humanitarian and social services provided by Al Mesbah Al Modie Foundation, including food distribution, medical support, water projects, and community assistance across Egypt.',
    'charity services Egypt, humanitarian projects, food distribution, medical aid, water projects, nonprofit services'
);
headerSection();
?>

<div class="services-container">
    <h1 class="services-title">Our Services</h1>

    <div class="services-grid">

      <?php
        for($i = 0; $i < count($allServices); $i++)
      {
      ?>
        <div class="service-card">
         <img src="images/project<?php echo $allServices[$i]["Id"]; ?>.jpg"
             alt="<?php echo $allServices[$i]["Name"]; ?>"
             class="service-img">

          <div class="service-copy">
            <h3 class="service-name">
                <?php echo $allServices[$i]["Name"]; ?>
            </h3>

            <p class="service-desc">
                <?php echo $allServices[$i]["Description"]; ?>
            </p>
          </div>
        </div>
      <?php
      }
      ?>

    </div>

    <h2 class="services-subtitle">Service Summary</h2>

    <table class="services-table">
      <tr>
        <th>Service</th>
        <th>Region</th>
        <th>Beneficiaries</th>
      </tr>
      <tr>
        <td>Ma’edet El Rahman</td>
        <td>Cairo</td>
        <td>300 families</td>
      </tr>
      <tr>
        <td>Distribution of Blankets</td>
        <td>Fayoum</td>
        <td>150 families</td>
      </tr>
      <tr>
        <td>Prostethic limbs</td>
        <td>Assiout</td>
        <td>10 individuals</td>
      </tr>
      <tr>
        <td>Homes renovated</td>
        <td>Sohag</td>
        <td>50 families</td>
      </tr>
      <tr>
        <td>Brides prepared</td>
        <td>Luxor</td>
        <td>50 individuals</td>
      </tr>

    </table>
</div>
<?php
pageFooter();
pageClose();
?>