    <?php include 'header.php'; ?>

        <!--Start breadcrumb area-->
        <section class="breadcrumb-style9-area">
            <div class="breadcrumb-style9-area-bg"
                style="background-image: url(assets/images/breadcrumb/breadcrumb-8.jpg);">
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="inner-content">
                            <div class="title" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1500">
                                <h2>Contact Us</h2>
                            </div>
                            <div class="breadcrumb-menu" data-aos="fade-down" data-aos-easing="linear"
                                data-aos-duration="1500">
                                <ul>
                                    <li><a href="index.php">Home</a></li>
                                    <li class="active">Contact Us</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End breadcrumb area-->

        <!--Start Contact Info style9 Area-->
        <section class="contact-info-style9-area">
            <div class="container">
                <div class="row">

                    <div class="col-xl-4">
                        <div class="contact-info-style9-content">
                            <div class="sec-title">
                                <h2>Get In Touch</h2>
                                <div class="sub-title">
                                    <p>We’d love to hear from you! Reach out with any questions or inquiries, and our team will be glad to assist.</p>
                                </div>
                            </div>
                            <ul>
                                <li>
                                    <div class="quick-contact-info-single-box">
                                        <div class="icon">
                                            <span class="icon-phone"></span>
                                        </div>
                                        <div class="text">
                                            <h3>Call Us</h3>
                                            <p>Make a call for general
                                                enquiries or book a visit.</p>
                                            <a href="tel:123456789">815-641-5000</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="quick-contact-info-single-box">
                                        <div class="icon">
                                            <span class="icon-send-1"></span>
                                        </div>
                                        <div class="text">
                                            <h3>Email Us</h3>
                                            <p>Send us a mail for general
                                                enquiries.</p>
                                            <a href="mailto:yourmail@email.com">support@infoschool.com</a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-8">
                        <div class="contact-page-map-outer">
                            <!--Map Canvas-->
                            <div class="map-canvas" data-zoom="12" data-lat="-37.817085" data-lng="144.955631"
                                data-type="roadmap" data-hue="#ffc400" data-title="Envato"
                                data-icon-path="assets/images/icon/map-marker-5.png"
                                data-content="Melbourne VIC 3000, Australia<br><a href='mailto:info@youremail.com'>info@youremail.com</a>">
                            </div>
                            <div class="overlay-content">
                                <h3>Our Location</h3>
                                <p>Green City, Odani, Port Harcourt, Rivers State.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!--End Contact Info style9 Area-->

        <!--Start Main Contact-->
        <section class="main-contact-form-area">
            <div class="container">
                <div class="sec-title text-center">
                    <div class="sub-title">
                        <div class="border-box"></div>
                        <h3>Contact with us</h3>
                    </div>
                    <h2>Write a Message</h2>
                </div>
                <div class="row">
                    <div class="col-xl-12">
                        <div class="contact-form">
                            <form id="contact-form" name="contact_form" class="default-form2"
                                action="assets/inc/sendmail.php" method="post">

                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <div class="input-box">
                                                <input type="text" name="form_name" id="formName"
                                                    placeholder="Full Name" required="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <div class="input-box">
                                                <input type="email" name="form_email" id="formEmail"
                                                    placeholder="Email Address" required="">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <div class="input-box">
                                                <input type="text" name="form_phone" value="" id="formPhone"
                                                    placeholder="Phone">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <div class="input-box">
                                                <input type="text" name="form_subject" value="" id="formSubject"
                                                    placeholder="Subject">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="form-group">
                                            <div class="input-box">
                                                <textarea name="form_message" id="formMessage"
                                                    placeholder="Write a Message" required=""></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-xl-12 text-center">
                                        <div class="button-box">
                                            <input id="form_botcheck" name="form_botcheck" class="form-control"
                                                type="hidden" value="">
                                            <button class="btn-one" type="submit" data-loading-text="Please wait...">
                                                <span class="txt">
                                                    send a message
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!--End Main Contact Form Area-->


    <?php include 'footer.php'; ?>