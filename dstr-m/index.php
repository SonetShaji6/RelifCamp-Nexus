<?php 
include 'db_config.php';
$faq_sql = "SELECT * FROM faq WHERE answer!='' ORDER BY created_at DESC";
$faq_result = mysqli_query($conn, $faq_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Disaster Response System</title>
    <!-- Custom Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet"> <!-- Assuming you have your custom bootstrap.min.css here -->
    <!-- Custom CSS -->
    <style>
        .about-container {
            border: 2px solid #154c87; /* Border with primary color */
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
            margin-top: 100px;
            color: #ffffff;
        }
        .team-member img {
            border-radius: 50%; /* Round images */
            width: 200px; /* Fixed size */
            height: 200px;
            object-fit: cover;
            border: 2px solid #2a0031; /* Optional: Add border around images */
        }
        .contact-form {
  margin-top: 40px;
}
.contact-form {
  margin-top: 40px;
}

.form-title {
  font-size: 28px;
  font-weight: bold;
  margin-bottom: 20px;
}
.form-title {
  font-size: 24px;
  font-weight: bold;
  margin-bottom: 20px;
}

.input-wrapper {
  margin-bottom: 15px;
}

.form-input {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.form-input:focus {
  border-color: #007bff;
  outline: none;
}

.form-btn {
  padding: 10px 20px;
  background-color: #007bff;
  color: #fff;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.form-btn:hover {
  background-color: #0062cc;
}
    </style>
    
</head>
<body>

<!-- Header will be injected here -->
<div id="header"><script src="js/public_header.js"></script></div>

<div class="container about-container">
   <div style="    display: flex;
   justify-content: space-between;
   align-items: center;">
    <h1 class="text-center mb-4" style="    margin-left: 25vw; margin-right: 2vw;">About Us</h1>
    <a href='#faq' class="btn btn-primary">Ask any Question</a>
   </div>
    <section class="mb-5">
        <h2>Our Mission</h2>
        <p>
            The Disaster Response System is dedicated to providing swift and effective response mechanisms in times of disaster. Our mission is to ensure that resources are allocated efficiently, victims receive timely medical aid, and communication channels remain open during critical times.
        </p>
    </section>
    <section class="mb-5">
        <h2>What We Do</h2>
        <p>
            We coordinate with various agencies and volunteers to manage disaster relief efforts. Our platform allows for real-time updates on resource availability, victim needs, and volunteer coordination. We also provide medical officers with the necessary tools to offer immediate care to those affected.
        </p>
        <ul>
            <li>Real-time disaster tracking and response</li>
            <li>Resource allocation and inventory management</li>
            <li>Victim and volunteer management</li>
            <li>Medical aid and support</li>
            <li>Communication and coordination</li>
        </ul>
    </section>
    <section class="mb-5">
        <h2>Our Team</h2>
        <p>
            Our team consists of dedicated professionals with backgrounds in emergency management, healthcare, technology, and logistics. We are passionate about making a difference and committed to improving disaster response efforts worldwide.
        </p>
        <div class="row">
            <div class="col-md-4 text-center team-member mb-4">
                <img src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg" alt="Team Member 1">
                <h3>John Doe</h3>
                <p>Chief Executive Officer</p>
            </div>
            <div class="col-md-4 text-center team-member mb-4">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSmDTGoPrHD82E1vnlWU19K--V55YPcipEYCP7jtv5rtKf2eV2bqUt_F-6cq79Zl7l7Oj8&usqp=CAU" alt="Team Member 2">
                <h3>Jane Smith</h3>
                <p>Chief Operations Officer</p>
            </div>
            <div class="col-md-4 text-center team-member mb-4">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRh0g2RlVneJZmdOOYO9qOGxycAGKQazJ_7CPFTwtWzdpUFCxttLEpdPZF0At-8Qx8lr1o&usqp=CAU" alt="Team Member 3">
                <h3>Emily Johnson</h3>
                <p>Chief Technology Officer</p>
            </div>
        </div>
    </section>
    <section class="mb-5">
        <h2>Our History</h2>
        <p>
            Founded in 2020, the Disaster Response System was created in response to the increasing frequency of natural disasters and the need for a more coordinated response. Since our inception, we have assisted in numerous disaster relief efforts, providing essential support to affected communities.
        </p>
    </section>
    
    <section>
        <h2>Contact Us</h2>
        <p>
            For more information or to get involved, please contact us at <a href="mailto:info@disasterresponse.com">info@disasterresponse.com</a>.
        </p>
    </section>
</div>
<div class="container about-container">

<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="height: 70vh;">
      <div class="modal-header">
        <h4 class="modal-title" id="myModalLabel">Ask Your Question</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
      </div>
      <div class="modal-body">
        <iframe id="modalIframe" src="" frameborder="0" style="width: 100%; height: 100%;"></iframe>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<section id="faq" class="scrollable-section"><br><br><br>
  <h2>FAQ</h2>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal" onclick="openModal('add_faq.php')">Ask</button>
  <div class="faq-list">
<?php while ($row = mysqli_fetch_assoc($faq_result)) { ?>  <div class="faq-item" style="background-color: rgba(255, 255, 255, 0.15); padding:10px; margin:10px; border-radius:10px;">
<h5><p><?php echo htmlspecialchars($row['question']); ?></p></h5>

<p style="text-align: left;"><strong>Answer:</strong> <?php echo htmlspecialchars($row['answer']); ?></p>
 </div> <?php } ?>

</div>
</section>

<script>
function openModal(url) {
  document.getElementById('modalIframe').src = url;
  $('#myModal').modal('show'); // Show the modal
}

function closeModal() {
  $('#myModal').modal('hide'); // Hide the modal
}
</script>
<section class="contact-options">
          <h3 class="h3 form-title">Contact Us Through</h3>
          <div class="social-buttons" style="    display: flex; flex-direction: column;">
            <a href="https://wa.me/+919778206866" class="btn btn-primary">
              <ion-icon name="logo-whatsapp"></ion-icon>
              <span>WhatsApp</span>
            </a><br>
            <a href="https://www.facebook.com/profile.php?id=100061213428297" class="btn btn-primary">
              <ion-icon name="logo-facebook"></ion-icon>
              <span>Facebook</span>
            </a><br>
            <a href="https://www.instagram.com/eth_real___/" class="btn btn-primary">
              <ion-icon name="logo-instagram"></ion-icon>
              <span>Instagram</span>
            </a><br>
            <a href="https://x.com/SonetShaji" class="btn btn-primary">
              <ion-icon name="logo-twitter"></ion-icon>
              <span>Twitter</span>
            </a>
            <!-- Add more social media options as needed -->
          </div>
          <br>
        </section>
      
        <section class="contact-form">
    <h3 class="h3 form-title">Contact Form</h3>

    <form id="contactForm" class="row g-3 needs-validation" novalidate>
        <div class="col-md-6">
            <label for="validationCustom01" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="validationCustom01" name="fullname" required>
            <div class="valid-feedback">
                Looks good!
            </div>
        </div>
        <div class="col-md-6">
            <label for="validationCustom02" class="form-label">Email</label>
            <input type="email" class="form-control" id="validationCustom02" name="email" required>
            <div class="valid-feedback">
                Looks good!
            </div>
        </div>
        <div class="col-12">
            <label for="validationTextarea" class="form-label">Message</label>
            <textarea class="form-control" id="validationTextarea" name="message" rows="3" required></textarea>
            <div class="valid-feedback">
                Looks good!
            </div>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit">Submit</button>
        </div>
    </form>
</section>

<script>
    document.getElementById('contactForm').addEventListener('submit', function(event) {
        event.preventDefault();
        
        const formData = new FormData(this);
        const emailContent = `
            Full Name: ${formData.get('fullname')}
            Email: ${formData.get('email')}
            Message: ${formData.get('message')}
        `;
        
        window.location.href = `mailto:sonetshaji5@gmail.com?subject=Contact%20Form%20Submission&body=${encodeURIComponent(emailContent)}`;
    });
</script>



  </section>


</div>



<!-- Footer will be injected here -->
<div id="footer"><script src="js/footer.js"></script></div>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
