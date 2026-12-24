# Diagramme de classe – Vite & Gourmand

![Diagramme de classe](diagramme-classes.png)

Le diagramme montre l'héritage des contrôleurs (tous héritent de `Controller`), les managers et les classes métier qu'ils créent.
Les dépendances entre contrôleurs et managers sont également détaillées dans le tableau ci-dessous.

| Contrôleur | Managers et classes utilisés |
| --- | --- |
| Controller (parent) | HoraireManager (horaires du pied de page, sur toutes les pages) |
| AdminController | StatistiqueManager, UtilisateurManager, MenuManager, Mailer |
| CommandeController | CommandeManager, AvisManager, UtilisateurManager, MenuManager, Mailer |
| EmployeController | PlatManager, HoraireManager, CommandeManager, AvisManager, MenuManager, Mailer |
| MenuController | PlatManager, ImageManager, MenuManager |
| PageController | AvisManager, Mailer |
| UtilisateurController | TentativeConnexionManager, UtilisateurManager, Mailer |