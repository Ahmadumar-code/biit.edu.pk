<style>
    @media (max-width: 991px) {
        .row>* {
            justify-content: center;
            flex-shrink: 0;
            width: 100%;
            max-width: 100%;
            padding-right: calc(var(--bs-gutter-x)* .5);
            padding-left: calc(var(--bs-gutter-x)* .5);
            margin-top: var(--bs-gutter-y);
        }

    }
.text-white svg{
    margin-top:13px;
}

    .widget-recent-post table tbody tr:hover a {
        color: gold;
    }

    .whatsapp-btn {
        color: green;
        background-color: white;
        border-color: green;
        border-radius: 20px;
        min-height: 70px;
        width: 300px;
        transition: background-color 0.3s, color 0.3s;
    }

    .whatsapp-btn:hover {
        background-color: azure;
        color: white;
    }

    .whatsapp-btn img {
        transition: filter 0.3s;
    }

    .white-icon {
        color: white;
    }

    .enhanced-logo img {
        width: 150px;
        height: auto;
    }

    .apply-now-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 20px;
        font-size: 16px;
        white-space: nowrap;
        min-width: 120px;
        height: 40px;
        line-height: 1;
    }

    .btn:hover,
    .btn-base:hover,
    .bg-base-9:hover {
        color: inherit;
        background-color: inherit;
    }

    @media (max-width: 768px) {
        .whatsapp-btn {
            margin-top: -20px;
            color: green;
            background-color: white;
            border-color: green;
            border-radius: 20px;
            min-height: 70px;
            width: 300px;
            transition: background-color 0.3s, color 0.3s;
        }

        .footer-subscribe .footer-subscribe-inner h2 {
            color: #fff;
            font-size: 25px;
            margin-bottom: -5px;
        }

        .apply-now-btn {
            font-size: 14px;
            padding: 8px 16px;
        }

        .footer-area {
            padding-left: 10px;
            padding-right: 10px;
        }

        .custom-container-footer {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }

        .widget_about .details {
            text-align: center !important;
        }

        .widget_nav_menu {
            text-align: center !important;
        }

        .widget_contact {
            text-align: center !important;
        }

        .whatsapp-btn p {
            font-size: 18px;
            /* Adjust font size for smaller screens */
        }
    }

    .list-unstyled {
        padding: 0;
        list-style: none;
    }

    .list-unstyled li {
        margin-bottom: 10px;
    }

    .list-unstyled li a {
        text-decoration: none;
        color: white;
    }

    .list-unstyled li a:hover {
        color: gold;
    }

    .social-media {
        list-style: none;
        padding: 0;
        display: flex;
        gap: 0px;
    }




    .social-media a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: lightblue;
        transition: transform 0.3s ease, border 0.3s ease;
        border: none;
        /* Ensure no border is shown initially */
        transform: scale(1);
    }

    .social-media a:hover {
        border: 2px solid white;
        /* Avoid padding to keep the icon centered */
        transform: scale(1.2);
        /* Adjust this value to control the growth */
    }
    @media screen and (max-width: 600px) {
        .widget .details{
            height: 80px !important;
        }
        
    }
  
</style>





<footer class="footer-area pt-0 bg-cover pd-top-90" style="background-image: url('./assets/img/bg/footer.png'); width:auto;">
    <div class="footer-subscribe">

    </div>
    <div class="container pt-5 pb-4" >
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="widget widget_about text-center text-md-start">
                    <div class="thumb Logo mb-3">
                        <img src="assets/img/about/BIIT_logo.png" alt="img" style="width: 120px; height: auto;">
                    </div>
                    <div class="details" style="text-align: left;">
                        <ul class="social-media d-flex justify-content-center justify-content-md-start">
                            <li class="me-3">
                                <a class="text-white" href="https://www.facebook.com/BIITOfficial/" target="_blank" style="background-color: #3b5998;">
                                    <i class="fab fa-facebook-f" style="color: white;"></i>
                                </a>
                            </li>

                            <li class="me-3">
                                <a class="text-white" href="https://www.instagram.com/biitofficial/" target="_blank" style="background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); border-radius: 50%; ">
                                    <i class="fab fa-instagram" style="color: white;"></i>
                                </a>
                            </li>

                            <li>
                                <a class="text-white" href="https://www.youtube.com/@biitofficial/" target="_blank" style="background-color: #FF0000; ">
                                    <i class="fab fa-youtube" style="color: white;"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="widget widget_nav_menu text-center text-md-start">
                    <h3 class="widget-title" style="text-align: left; margin-top:10px;">All Links</h3>

                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="About-Us"><i style="color: white;" class="fas fa-arrow-right me-1"></i> About us</a></li>
                        <li class="mb-2"><a href="admission"><i style="color: white;" class="fas fa-arrow-right me-1"></i> Admissions</a></li>
                        <li class="mb-2"><a href="degree"><i style="color: white;" class="fas fa-arrow-right me-1"></i> Academic Programs</a></li>
                        <li><a href="Contact-Us"><i style="color: white;" class="fas fa-arrow-right me-1"></i> Contact us</a></li>

                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="widget widget-recent-post text-center text-md-start">
                    <h3 class="widget-title" style="text-align: left; margin-top:10px;">Contact Info</h3>
                    <table style="border-collapse: collapse; width: 100%; border:none; margin-top:-8px">
                        <tbody>
                            <tr>
                                <td style="border: none; padding: 8px;">
                                    <i style="color: white;" class="fas fa-map-marker-alt"></i>
                                </td>
                                <td style="color: white; border: none; padding: 8px; text-align:left">
                                    <a href="https://www.google.com/maps/search/?api=1&query=106-A%2F1+Murree+Rd%2C+Block+A+Satellite+Town+Rawalpindi%2C+Pakistan" target="_blank" style="color: white; text-decoration: none;"
                                        onmouseover="this.style.color='gold';"
                                        onmouseout="this.style.color='white';">
                                        106-A/1 Murree Rd, Block A Satellite Town Rawalpindi, Pakistan
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td style="border: none; padding: 8px;">
                                    <i style="color: white; margin-right: 8px;" class="fas fa-phone-alt"></i>
                                </td>
                                <td style="color: white; border: none; padding: 8px;text-align:left">
                                    <a href="tel:+923360572652" style="color: white; text-decoration: none;"
                                        onmouseover="this.style.color='gold';"
                                        onmouseout="this.style.color='white';">
                                        (+92) 336-0572652
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td style="border: none; padding: 8px;">
                                    <i style="color: white; margin-right: 8px;" class="fas fa-envelope"></i>
                                </td>
                                <td style="color: white; border: none; padding: 8px;text-align:left">
                                    <a href="mailto:admissions@biit.edu.pk" style="color: white; text-decoration: none;"
                                        onmouseover="this.style.color='gold';"
                                        onmouseout="this.style.color='white';">
                                        admissions@biit.edu.pk
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</footer>


<script>
document.addEventListener("DOMContentLoaded", function () {
  const imgs = document.querySelectorAll("img");

  imgs.forEach(img => {
    // Handle data-src and data-srcset first (for lazy-loaded images)
    ['src', 'data-src'].forEach(attr => {
      let src = img.getAttribute(attr);
      if (src && src.includes(".")) {
        let newSrc = src.replace(/(\.[a-zA-Z0-9]+)(\?.*)?$/, ".webp$2");
        img.setAttribute(attr, newSrc);
      }
    });

    ['srcset', 'data-srcset'].forEach(attr => {
      let srcset = img.getAttribute(attr);
      if (srcset) {
        let newSrcset = srcset.replace(/(\.[a-zA-Z0-9]+)(\s|,|$)/g, ".webp$2");
        img.setAttribute(attr, newSrcset);
      }
    });
  });
});
</script>
<script>
window.addEventListener("load", function () {
  document.querySelectorAll("img").forEach(img => {
    let src = img.getAttribute("src");
    if (src && src.includes(".") && !src.endsWith(".webp")) {
      let newSrc = src.replace(/(\.[a-zA-Z0-9]+)(\?.*)?$/, ".webp$2");
      img.setAttribute("src", newSrc);
      console.log("Converted:", newSrc);
    }
  });
});
</script>



<script src="assets/js/fontawesome.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>

<script src="assets/js/main.js"></script>