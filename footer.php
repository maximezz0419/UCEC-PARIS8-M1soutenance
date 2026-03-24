</main>

    <footer>
        <div class="footer-content">
            <div class="footer-main">
                <div class="logo-footer">
                    <img src="images/LOGO-PARIS8.jpg" alt="UCEC Paris 8 Logo" class="imglogo">
                <span class="textlogo" data-key="title">UCEC PARIS 8</span>
                </div>

                <p class="footer-description" data-key="footerDescription">
                    Union des chercheurs et des étudiants chinois est une association fondée en 2015, réunissant des chercheurs et
étudiants chinois inscrits à l’Université Paris 8.
                </p>

                <div class="sociallinks">
                    <!-- Instagram -->
                    <a href="https://www.instagram.com/ucec_parisviii?igsh=YTIzbW40cGdlb3hl" target="_blank" aria-label="Instagram">
                        <i class="fab fa-instagram" style="font-size:22px;"></i>
                    </a>
                    <!-- WeChat -->
                    <a href="https://mp.weixin.qq.com/s/prTDg62Rr15yQLfPmsPPuw" target="_blank" aria-label="WeChat">
                        <i class="fab fa-weixin" style="font-size:22px;" ></i>
                    </a>
                    <!-- Email -->
                    <a href="mailto:UCEC-Paris8@outlook.com" target="_blank" aria-label="Email">
                        <i class="fas fa-envelope"></i>
                    </a>

                </div>
            </div>

            <!-- 页脚赞助部分 Partners Section -->
            <div class="sectionfooter">
                <h2 data-key="partnershipLinks">Partenaires & Sponsors</h2>
                <ul>
                    <li><a href="https://www.asso-ede.com/" target="_blank" rel="noopener noreferrer">Association Esthétique de l'Est</a></li>
                    <li><a href="https://www.instagram.com/asso.mugua/" target="_blank" rel="noopener noreferrer">Association Mugua</a></li>
                    <li><a href="https://www.instagram.com/artcssa/" target="_blank" rel="noopener noreferrer">ART CSSA</a></li>
                    <li><a href="https://www.facebook.com/UCECParisSud/?locale=zh_CN" target="_blank" rel="noopener noreferrer">UCEC-UPS</a></li>
                </ul>
            </div>

            <div class="sectionfooter">
                <div class="newsletter">
                    <div class="newslettertitle" data-key="newsletter_title">Informations de l'Ambassade</div>
                    <p class="newslettertext" data-key="newsletter_text">
                        Restez informé des dernières activités, services et actualités.
                    </p>
                    <button type="button" class="newsletterbutton" data-key="newsletter_button" onclick="window.open('https://fr.china-embassy.gov.cn/', '_blank')">
                        Visiter l'Ambassade de Chine en France
                    </button>
                    
                </div>
            </div>
        </div>

        <div class="bottom">
            <p data-key="footer_text">🌊 &copy; Favoriser l’échange culturel et académique entre étudiants chinois et européens 🌊
                Provided by <a href="paris8.ucec@gmail.com" rel="nofollow noopener" data-key="footer_link">© 2025 UCEC Paris 8</a> Tous
                droits réservés</p>
        </div>
    </footer>
    <!-- 报名活动 inscription modal-->
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2>Formulaire d'inscription</h2>
            <form id="inscription-form">
                <div class="form-inscription-group">
                <label for="nom" class="sr-only">Nom</label>
                <input type="text" id="nom" name="nom" placeholder="Nom" required>
                </div>

                <div class="form-inscription-group">
                <label for="prenom" class="sr-only">Prénom</label>
                <input type="text" id="prenom" name="prenom" placeholder="Prénom" required>
                </div>

                <div class="form-inscription-group">
                <label for="inscriptionemail" class="sr-only">Email</label>
                <input type="email" id="inscriptionemail" name="email" placeholder="Votre e-mail" aria-describedby="inscriptionemail" required>
                </div>

                <div class="form-inscription-group">
                <label for="telephone" class="sr-only">Téléphone</label>
                <input type="text" id="telephone" name="telephone" placeholder="Téléphone">
                </div>

                <div class="form-inscription-group">
                <label for="id_event" class="sr-only">Événement</label>
                <select id="id_event" name="id_event" required>
                    <option value="">-- Sélectionnez un événement --</option>
                    <?php foreach($events as $ev): 
                        // 查询当前活动报名人数 chercher le nombre d'inscriptions pour l'événement actuel
                        $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE id_event = ?");
                        $stmt->execute([$ev['id_event']]);
                        $nombre_inscrits = (int)$stmt->fetchColumn();

                        $full = $ev['capacite'] > 0 && $nombre_inscrits >= $ev['capacite'];
                    ?>
                        <option value="<?= htmlspecialchars($ev['id_event']) ?>" <?= $full ? 'disabled' : '' ?>>
                            <?= htmlspecialchars($ev['titre']) ?> <?= $full ? '(Complet)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                </div>
                <button type="submit">Valider</button>
            </form>
            <div id="message-modal"></div>
        </div>
    </div>
    
<script src="UCEC-Paris8.js"></script>
<script src="theme-toggle.js"></script>



</body>

</html>