<?php require 'header.php'; ?>

<!-- ===================== 联系我们部分 Section Contact ===================== -->
    <section id="contact" class="fade-in">
        <h1 class="sectiontitre" data-key="contact_title">Un petit message, une grande rencontre</h1>
        <div class="contact-container">
            <div class="contactinformation">
                <h2 data-key="contact_team">L’équipe UCEC Paris 8</h2>
                <div class="contactdetails">

                    <!-- ===邮箱 Email=== -->
                    <div class="contactdetailsinfo">
                        <div class="contactdetailsicon"><i class="fab fa-instagram" style="font-size:28px;"></i></div>
                        <div class="contactdetailstext">
                            <div class="contactdetailsmoyen" data-key="contact_ins_label">Instagram</div>
                            <div class="contactusefulinfo">ucec_parisviii</div>
                        </div>
                    </div>

                    <!-- ===电话 Phone=== -->
                    <div class="contactdetailsinfo">
                        <div class="contactdetailsicon"><img src="images/wechat.png" style="width: 28px; height: 28px;" alt="wechat logo"></div>
                        <div class="contactdetailstext">
                            <div class="contactdetailsmoyen" data-key="contact_phone_label">Compte Officiel Wechat</div>
                            <div class="contactusefulinfo">巴黎八大学联UCEC</div>
                        </div>
                    </div>

                    <!-- ===地址 Address=== -->
                    <div class="contactdetailsinfo">
                        <div class="contactdetailsicon">🏢</div>
                        <div class="contactdetailstext">
                            <div class="contactdetailsmoyen" data-key="contact_address_label">Adresse</div>
                            <div class="contactusefulinfo">Université Paris 8 Vincennes - Saint-Denis<br>2 Rue de la
                                Liberté, 93200 Saint-Denis</div>
                        </div>
                    </div>

                    <!-- ===服务时间 Service Hours=== -->
                    <div class="contactdetailsinfo">
                        <div class="contactdetailsicon">⏰</div>
                        <div class="contactdetailstext">
                            <div class="contactdetailsmoyen" data-key="contact_hours_label">Horaires de service</div>
                            <div class="contactusefulinfo" style="white-space: pre-line;" data-key="contact_hours_value">Du lundi au vendredi : 9h00 – 18h00<br>Service en ligne : disponible 7j/7</div>
                        </div>
                    </div>
                </div>

                <!-- ===具体位置 Map=== -->
                <div class="locationmap">
                    <div class="map-header" data-key="contact_map_header">Localisation de l’Association</div>
                    <div class="map-placeholder" style="overflow: hidden; border-radius: 12px;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2621.777812229658!2d2.3615396156743243!3d48.945541879295756!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66b707b3f2d3f%3A0x91b5d0b8e5343f8c!2sUniversit%C3%A9%20Paris%208%20Vincennes%20-%20Saint-Denis!5e0!3m2!1sfr!2sfr!4v1700000000000!5m2!1sfr!2sfr"
                            style="width:100%; height:200px; border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                    <div class="station-coordinates" style="white-space: pre-line;" data-key="contact_map_coordinates">
                        <strong>Adresse :</strong> 2 Rue de la Liberté, 93526 Saint-Denis, France<br>
                        <strong>Accès :</strong> Métro Ligne 13 – Saint-Denis Université
                    </div>
                </div>
                
                
            </div>


            <!-- ===站内信联系表单 Contact Form=== -->
            <form class="contactform" action="send-mail.php" method="POST" enctype="multipart/form-data">

                <!-- 联系人姓名 Contact Name -->
                <div class="infoform">
                    <label for="name" data-key="contactform_name_label">Nom</label>
                    <input type="text" id="name" name="name" placeholder="Ex: John Doe" data-key="contactform_name_placeholder" required>
                </div>

                <!-- 联系人邮箱 Contact Email -->
                <div class="infoform">
                    <label for="contactemail" data-key="contactform_email_label">Email</label>
                    <input type="email" id="contactemail" name="email" placeholder="example@example.com" data-key="contactform_email_placeholder" aria-describedby="contactemail" required>
                </div>

                <!-- 联系人电话 Contact Phone -->
                <div class="infoform">
                    <label for="phone" data-key="contactform_phone_label">Téléphone</label>
                    <input type="text" id="phone" name="phone" placeholder="+33 x xx xx xx xx" data-key="contactform_phone_placeholder" required>
                </div>

                <!-- 联系人机构 Contact Organization -->
                <div class="infoform">
                    <label for="organization" data-key="contactform_org_label">Institution / Organisation</label>
                    <input type="text" id="organization" name="organization" placeholder="Institution / Organisation" data-key="contactform_org_placeholder" required>
                </div>

                <!-- 联系人需求类型 Contact Type of Inquiry -->
                <div class="infoform">
                    <label for="type" data-key="contactform_type_label">Type de demande</label>
                    <select id="type" name="type" required>
                    <option value="" data-key="contactform_type_option_default">Sélectionnez un type</option>
                    <option value="Demande de collaboration" data-key="contactform_type_option_collab">Demande de collaboration</option>
                    <option value="Question administrative" data-key="contactform_type_option_admin">Question administrative</option>
                    <option value="Conseil académique" data-key="contactform_type_option_academic">Conseil académique</option>
                    <option value="Autre" data-key="contactform_type_option_other">Autre</option>
                    </select>
                </div>

                <!-- 联系人留言 Contact Message -->
                <div class="infoform">
                    <label for="message" data-key="contactform_message_label">Message</label>
                    <textarea id="message" name="message" rows="6" placeholder="Mettre votre message ici" data-key="contactform_message_placeholder" required></textarea>
                </div>

                <!-- 联系人附件 Contact Attachment -->
                <div class="infoform">
                    <label for="attachment" data-key="contactform_attachment_label">Pièce jointe</label>
                    <input type="file" id="attachment" name="attachment" data-key="contactform_attachment_placeholder">
                </div>

                <button type="submit" class="dive-button" data-key="contactform_submit">Envoyer le message</button>
            </form>

            
        </div>
    </section>

<?php require 'footer.php'; ?>