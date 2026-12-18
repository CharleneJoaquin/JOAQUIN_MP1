<?php
require __DIR__ . '/connect.php';

$inquiries = $conn->query("SELECT * FROM inquiries ORDER BY submitted_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>

<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Chromatix | Contact Us</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/contact-us.css">
        <link rel="stylesheet" href="css/view-inquiries.css">
    </head>
    
    <body>
        <div class="headerBar">
            <span id="headerBarRed"></span><span id="headerBarBlue"></span><span id="headerBarGreen"></span><span id="headerBarYellow"></span>
        </div>

        <header>
            <a href="index.html" class="headerLogo">
                <img src="photos/logo.png" id="logoHeader" alt="Chromatix Digital Graphics Design and Printing">
                <img src="photos/logoText.png" id="logoTextHeader" alt="Chromatix Digital Graphics Design and Printing">
            </a>
            <nav>
                <a class="page" href="index.html">Home</a>
                <a class="page" href="products.html">Products</a>
                <a class="page" href="gallery.html">Gallery</a>
                <a class="page active" href="contact.php">Contact Us</a>
                <a class="page" href="user-ratings.html">User Ratings</a>
            </nav>
        </header>

<!--START OF MAIN-->

        <main>
            <section id="contactMain">
                <div class="contactText">
                    <h2 id="headline">Inquiries Table</h2>
                </div>

                <div class="tableWrap">
                    <table class="inquiryTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Product</th>
                                <th>Message</th>
                                <th>Submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tbody>
                                <?php foreach ($inquiries as $inquiry): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($inquiry['id']) ?></td>
                                        <td><?= htmlspecialchars($inquiry['full_name']) ?></td>
                                        <td><?= htmlspecialchars($inquiry['phone']) ?></td>
                                        <td><?= htmlspecialchars($inquiry['email']) ?></td>
                                        <td><?= htmlspecialchars($inquiry['product']) ?></td>
                                        <td><?= htmlspecialchars($inquiry['message']) ?></td>
                                        <td><?= htmlspecialchars($inquiry['submitted_at']) ?></td>
                                    </tr>
                                <?php endforeach; ?>

                                <?php if (empty($inquiries)): ?>
                                    <tr><td colspan="7" class="muted">No inquiries yet.</td></tr>
                                <?php endif; ?>
</tbody>
                        </tbody>
                    </table>
                </div>

            </section>
        </main>

<!--END OF MAIN-->

        <footer>
            <div class="footerLogo">
                <a href="index.html" class="headerLogo">
                    <img src="photos/logoFullVer1.png" alt="Chromatix Digital Graphics Design and Printing">
                </a>
                <p class="footerAbout">A shop based in Olongapo City, for all your printing needs! We offer many services perfect for events and everything your business requires.</p>
            </div>

            <div class="footerPages">
                <h4>PAGES</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="products.html">Products</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="user-ratings.html">User Ratings</a></li>
                </ul>
            </div>

            <div class="footerContact">
                <h4><a href="contact.php">CONTACT US</a></h4>
                <p><a href="tel:+639258585622">+(63) 925 858 5622</a></p>
                <p><a href="mailto:chromatix08@gmail.com">chromatix08@gmail.com</a></p>
                <p><a href="https://www.facebook.com/ChromatixDigitalGraphic">facebook.com/ChromatixDigitalGraphic</a></p>
                <p><a href="https://maps.app.goo.gl/qVREdaC6y2ZSpnni7">Lot 7 Block 6, Duhat St. Gordon Heights, Olongapo City, Zambales</a></p>
            </div>

            <p class="copyright">&copy; 2016 Chromatix Digital Graphics Design and Printing.</p>
        </footer>

        <script src="https://code.jquery.com/jquery-4.0.0.min.js" integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>

        <!--for colored icons in the contact us box-->
        <script src="https://unpkg.com/lucide@0.469.0"></script>
        <script>lucide.createIcons();</script>
    </body>
</html>
