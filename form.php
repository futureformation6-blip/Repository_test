<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire cahier de charge</title>
    <link rel="stylesheet" href="from.css">
</head>
<body>
    <main class="page">
        <header class="hero">
            <p class="eyebrow">Cahier de charge</p>
            <h1>Formulaire de collecte projet</h1>
            <p class="lead">Centralise les besoins, contraintes et objectifs pour démarrer ton projet sur des bases claires.</p>
        </header>

        <form class="cahier-form" action="database.php" method="POST">
            <section class="card">
                <h2>Informations générales</h2>
                <div class="grid-2">
                    <label>
                        Nom du projet
                        <input type="text" name="projet_nom" placeholder="Ex: Refonte site vitrine" required>
                    </label>
                    <label>
                        Date de démarrage souhaitée
                        <input type="date" name="projet_start">
                    </label>
                </div>
                <div class="grid-2">
                    <label>
                        Responsable du projet
                        <input type="text" name="projet_contact" placeholder="Nom et prénom">
                    </label>
                    <label>
                        Email de contact
                        <input type="email" name="projet_email" placeholder="ex: contact@exemple.com" required>
                    </label>
                </div>
                <label>
                    Description rapide du projet
                    <textarea name="projet_resume" rows="4" placeholder="Contexte, enjeux, priorités..."></textarea>
                </label>
            </section>

            <section class="card">
                <h2>Objectifs et audience</h2>
                <label>
                    Objectifs principaux
                    <textarea name="projet_objectifs" rows="4" placeholder="Ex: générer des leads, vendre en ligne, gagner en visibilité..."></textarea>
                </label>
                <div class="grid-2">
                    <label>
                        Audience cible
                        <input type="text" name="projet_cible" placeholder="Ex: TPE/PME, particuliers, B2B...">
                    </label>
                    <label>
                        Zone géographique
                        <input type="text" name="projet_zone" placeholder="Ex: France, Europe, local...">
                    </label>
                </div>
                <fieldset class="choices">
                    <legend>Ton projet doit-il être multilingue ?</legend>
                    <label><input type="radio" name="projet_lang" value="oui"> Oui</label>
                    <label><input type="radio" name="projet_lang" value="non" checked> Non</label>
                </fieldset>
            </section>

            <section class="card">
                <h2>Fonctionnalités attendues</h2>
                <div class="grid-3">
                    <label class="check"><input type="checkbox" name="features[]" value="contact"> Formulaire de contact</label>
                    <label class="check"><input type="checkbox" name="features[]" value="blog"> Blog / actualités</label>
                    <label class="check"><input type="checkbox" name="features[]" value="ecommerce"> Boutique en ligne</label>
                    <label class="check"><input type="checkbox" name="features[]" value="auth"> Espace membre</label>
                    <label class="check"><input type="checkbox" name="features[]" value="rdv"> Prise de rendez-vous</label>
                    <label class="check"><input type="checkbox" name="features[]" value="newsletter"> Newsletter</label>
                </div>
                <label>
                    Autres fonctionnalités
                    <input type="text" name="features_autres" placeholder="Ex: réservation, paiement, export...">
                </label>
            </section>
                                 
            <section class="card">
                <h2>Contenus et design</h2>
                <div class="grid-2">
                    <label>
                        Qui fournit les contenus ?
                        <select name="contenus_source">
                            <option value="client">Le client</option>
                            <option value="agence">L'agence</option>
                            <option value="mixte">Mixte</option>
                        </select>
                    </label>
                    <label>
                        Identité visuelle existante ?
                        <select name="identite_visuelle">
                            <option value="oui">Oui</option>
                            <option value="non">Non</option>
                            <option value="partiel">Partielle</option>
                        </select>
                    </label>
                </div>
                <label>
                    Références / sites que tu aimes
                    <textarea name="refs" rows="3" placeholder="Liens, inspirations, styles..."></textarea>
                </label>
            </section>

            <section class="card">
                <h2>Contraintes techniques (Optionel)</h2>
                <div class="grid-2">
                    <label>
                        Hébergement actuel 
                        <input type="text" name="hebergement" placeholder="Ex: OVH, o2switch...">
                    </label>
                    <label>
                        Nom de domaine
                        <input type="text" name="domaine" placeholder="ex: monsite.com">
                    </label>
                </div>
                <fieldset class="choices">
                    <legend>CMS souhaité</legend>
                    <label><input type="radio" name="cms" value="wordpress" checked> WordPress</label>
                    <label><input type="radio" name="cms" value="autre"> Autre</label>
                    <label><input type="radio" name="cms" value="aucun"> Aucun</label>
                </fieldset>
                <label>
                    Contraintes spécifiques
                    <textarea name="contraintes" rows="3" placeholder="Sécurité, RGPD, intégrations, accessibilité..."></textarea>
                </label>
            </section>

            <section class="card">
                <h2>Budget et délais</h2>
                <div class="grid-3">
                    <label>
                        Budget estimé (€)
                        <input type="number" name="budget" min="0" step="100">
                    </label>
                    <label>
                        Délai souhaité
                        <select name="delai">
                            <option value="1m">Moins d'1 mois</option>
                            <option value="2-3m">2-3 mois</option>
                            <option value="4-6m">4-6 mois</option>
                            <option value="6m+">Plus de 6 mois</option>
                        </select>
                    </label>
                    <label>
                        Priorité
                        <select name="priorite">
                            <option value="basse">Basse</option>
                            <option value="moyenne" selected>Moyenne</option>
                            <option value="haute">Haute</option>
                        </select>
                    </label>
                </div>
            </section>

            <section class="card">
                <h2>Validation</h2>
                <label class="check">
                    <input type="checkbox" name="rgpd" required>
                    J'accepte que mes informations soient utilisées pour traiter ma demande.
                </label>
                <div class="actions">
                    <button type="reset" class="btn ghost">Réinitialiser</button>
                    <button type="submit" class="btn primary">Envoyer le cahier de charge</button>
                </div>
            </section>
        </form>
    </main>
</body>
</html>

<?php



