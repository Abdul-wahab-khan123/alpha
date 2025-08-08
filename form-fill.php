 <?php include "include/links.php";
 $event = $_GET['event'];
 ?>

 <div class="banner-check">
     <div class="auto-container">
         <div class="main-img">
             <img src="assets/images/logo.png" alt="img">
         </div>
         <div class="head">
             <?php if($event == "12-pillars-of-real-estate"){ ?>
            <h2>Join to "12 pillars of real Estate" with <br>Michael Putnam.</h2>
            <?php }else if($event == "one-on-one-coaching"){ ?>
            <h2>Join to "One on One Coaching Program" with <br>Michael Putnam.</h2>
            <?php }else if($event == "our-prospecting-school"){ ?>
            <h2>Join to "Prospecting School" with <br>Michael Putnam.</h2>
            <?php }else if($event == "master-class-webinar"){ ?>
            <h2>Join to "Master Class Webinar" with <br>Michael Putnam.</h2>
            <?php }else{ ?>
            <h2>Join to "speaking engagement" with <br>Michael Putnam.</h2>
            <?php } ?>
             <p>Get exclusive 3-day LIVE training with Michael's team when you
                 pay in full ($3000 value)
             </p>
         </div>
     </div>
 </div>

 <div class="check-out-sec">
     <div class="auto-container">
         <div class="form">
             <h3>Contact Information <span></span></h3>
             <form action method="post">
                 <div class="main-box">
                     <div class="row">
                         <div class="col-12 col-xxl-6 col-xl-6 col-lg-6 col-md-6 pe-0">
                             <div class="input-group check-group">
                                 <input type="text" name="name" class="form-control check-input bordeer"
                                     placeholder="First Name">
                             </div>
                         </div>
                         <div class="col-12 col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                             <div class="input-group check-group">
                                 <input type="text" name="name" class="form-control check-input"
                                     placeholder="Last Name">
                             </div>
                         </div>
                         <div class="col-12 col-xxl-12 col-xl-12 col-lg-12 col-md-12">
                             <div class="input-group check-group">
                                 <input type="email" name="email" class="form-control check-input" placeholder="Email">
                             </div>
                         </div>
                         <div class="col-12 col-xxl-12 col-xl-12 col-lg-12 col-md-12">
                             <div class="input-group check-group">
                                 <input type="number" name="number" class="form-control check-input bottom"
                                     placeholder="Phone Number">
                             </div>
                         </div>
                     </div>
                 </div>
                 <h3 class="Select">Select Product <span></span></h3>
                 <?php if($event == "12-pillars-of-real-estate"){ ?>
                    <div class="ratio-box">
                         <div class="form-check">
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="radio1" value="full"
                                 data-name='Pay Full $12,000 for "12 Pillars Of Real Estate . The Million Dollar Blueprint."'
                                 data-price="$12,000.00">
                             <div class="two-line">
                                 <label class="form-check-label" for="radio1">
                                     Pay Full $12,000 for
                                     "12 Pillars Of Real Estate . The Million Dollar Blueprint."
                                 </label>
                                 <div class="price">$12,000.00</div>
                             </div>
                         </div>
                         <div class="form-check">
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="radio2"
                                 value="monthly"
                                 data-name="Pay Monthly $1,150.00 for 12 Pillars Of Real Estate . The Million Dollar Blueprint."
                                 data-price="$1,150.00 / month">
                             <div class="two-line">
                                 <label class="form-check-label" for="radio2">
                                     Pay Monthly $1,150.00 for 12 Pillars Of Real Estate . The Million Dollar Blueprint.
                                 </label>
                                 <div class="price">$1,150.00 / month</div>
                             </div>
                         </div>
                         <div class="form-check bottom">
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="radio3" value="twopay"
                                 data-name="Pay 2x - $6,000 Pillars Of Real Estate . The Million Dollar Blueprint."
                                 data-price="$6,000.00 / month - 2 total">
                             <div class="two-line">
                                 <label class="form-check-label" for="radio3">
                                     Pay 2x - $6,000 Pillars Of Real Estate . The Million Dollar Blueprint.
                                 </label>
                                 <div class="price">$6,000.00 / month - 2 total</div>
                             </div>
                         </div>
                    </div>
                <?php }else if($event == "one-on-one-coaching"){ ?>
                    <div class="ratio-box">
                         <div class="form-check">
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="radio1" value="full"
                                 data-name='Pay Monthly $2,500.00 for One-on-One Coaching'
                                 data-price="$2,500.00">
                             <div class="two-line">
                                 <label class="form-check-label" for="radio1">
                                     Pay Monthly $2,500.00 for One-on-One Coaching
                                 </label>
                                 <div class="price">$2,500.00 / month</div>
                             </div>
                         </div>
                         <div class="form-check bottom">
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="radio2"
                                 value="monthly"
                                 data-name="Pay Full $24,000.00 Annually for One-on-One Coaching"
                                 data-price="$24,000.00">
                             <div class="two-line">
                                 <label class="form-check-label" for="radio2">
                                     Pay Full $24,000.00 Annually for One-on-One Coaching
                                 </label>
                                 <div class="price">$24,000.00</div>
                             </div>
                         </div>
                    </div>
                <?php }else if($event == "our-prospecting-school"){ ?>
                    <div class="ratio-box">
                         <div class="form-check bottom">
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="radio1" value="full"
                                 data-name='Pay One-Time $1,000.00 for Prospecting School"'
                                 data-price="$1,000.00">
                             <div class="two-line">
                                 <label class="form-check-label" for="radio1">
                                     Pay One-Time $1,000.00 for Prospecting School
                                 </label>
                                 <div class="price">$1,000.00</div>
                             </div>
                         </div>
                    </div>
                <?php }else if($event == "master-class-webinar"){ ?>
                    <div class="ratio-box">
                         <div class="form-check bottom">
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="radio1" value="full"
                                 data-name='Pay One-Time $399.00 for Master Class'
                                 data-price="$399.00">
                             <div class="two-line">
                                 <label class="form-check-label" for="radio1">
                                     Pay One-Time $399.00 for Master Class
                                 </label>
                                 <div class="price">$399.00</div>
                             </div>
                         </div>
                    </div>
                <?php }else{ ?>
                    <div class="ratio-box">
                         <div class="form-check">
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="radio1" value="full"
                                 data-name='Pay Full $12,000 for
                                     "SPEAKING ENGAGEMENT."'
                                 data-price="$12,000.00">
                             <div class="two-line">
                                 <label class="form-check-label" for="radio1">
                                     Pay Full $12,000 for
                                     "SPEAKING ENGAGEMENT."
                                 </label>
                                 <div class="price">$12,000.00</div>
                             </div>
                         </div>
                         <div class="form-check">
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="radio2"
                                 value="monthly"
                                 data-name="Pay Monthly $1,150.00 for SPEAKING ENGAGEMENT."
                                 data-price="$1,150.00 / month">
                             <div class="two-line">
                                 <label class="form-check-label" for="radio2">
                                     Pay Monthly $1,150.00 for SPEAKING ENGAGEMENT.
                                 </label>
                                 <div class="price">$1,150.00 / month</div>
                             </div>
                         </div>
                         <div class="form-check bottom">
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="radio3" value="twopay"
                                 data-name="Pay 2x - $6,000 SPEAKING ENGAGEMENT."
                                 data-price="$6,000.00 / month - 2 total">
                             <div class="two-line">
                                 <label class="form-check-label" for="radio3">
                                     Pay 2x - $6,000 SPEAKING ENGAGEMENT.
                                 </label>
                                 <div class="price">$6,000.00 / month - 2 total</div>
                             </div>
                         </div>
                    </div>
                <?php } ?>
                
                 <h3 class="Payment">Payment Information<span></span></h3>
                 <div class="CARD">
                     <div class="row">
                         <div class="col-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                             <button class="card-btn">
                                 <i class="fas fa-credit-card payment-icon"></i>
                                 card
                             </button>
                         </div>
                         <div class="col-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                             <button class="card-btn">
                                 <i class="fab fa-paypal payment-icon"></i>
                                 paypal
                             </button>
                         </div>
                     </div>
                     <div class="multip-input">
                         <div class="input-with-icon">
                             <img src="assets/images/maestro.svg" alt="Search" />
                             <input type="text" placeholder="Card Number" />
                         </div>
                         <input type="date" name>
                         <input type="text" name placeholder="CVV">
                     </div>
                     <div class="accor">
                         <div class="accordion" id="accordionExample">
                             <div class="accordion-item">
                                 <h2 class="accordion-header" id="headingThree">
                                     <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                         data-bs-target="#collapseThree" aria-expanded="false"
                                         aria-controls="collapseThree">
                                         Summary
                                     </button>
                                 </h2>
                                 <div id="collapseThree" class="accordion-collapse collapse"
                                     aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                     <div class="accordion-body">
                                         <div class="total">
                                             <p>Pay Full $12,000 for
                                                 "12 Pillars Of Real Estate . The Million Dollar Blueprint."</p>
                                             <p>$12,000.00</p>
                                         </div>
                                         <div class="total">
                                             <p>Taxes</p>
                                             <p>$0.00</p>
                                         </div>
                                         <div class="total total02">
                                             <p>Total</p>
                                             <h6>$12,000.00</h6>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="form-btn">
                     <a href="coaching.php" class="btn submit back-btn">Back</a>
                     <button type="submit" class="btn submit">Submit</button>
                 </div>
             </form>
         </div>
     </div>
 </div>

 <footer class="main-footer style-two">
     <div class="foot-box">
         <div class="auto-container">
             <div class="row clearfix-box">
                 <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12 ">
                     <div class="copy-right copy-right02">
                         <div class="main-im">
                             <img src="assets/images/logo.png" alt="img">
                         </div>
                         <p>
                             <span>THE ALPHA U - © 2025 All Rights
                                 Reserved</span>
                             8280 Willow Oaks Corporate Drive, Suite 425,
                             Fairfax, Virginia 22031
                             <span>Terms - Support - Affiliates</span>
                         </p>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </footer>

 <div class="scroll-to-top">
     <div>
         <div class="scroll-top-inner">
             <div class="scroll-bar">
                 <div class="bar-inner"></div>
             </div>
             <div class="scroll-bar-text">Go To Top</div>
         </div>
     </div>
 </div>

 <?php include "include/script.php";?>