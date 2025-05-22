export const fr = {
  apiDefinition: {
    warningMessage: 'XXXXXXX',
    errorMessage: 'ZZZZZZZ',
  },
  authentication: {
    connectToGoogle: 'Se connecter à Google',
    startWithGoogle: 'Démarrer en se connectant à Google',
    refreshToken: 'Rafraîchir mon token de connexion',
    redirection: {
      title: 'Redirection...',
      subtitle:
        "Vous vous êtes connecté.e avec succès, vous allez être redirigé.e vers l'accueil du site dans un instant",
    },
  },
  hero: {
    title: 'Une petite patte pour l\'éducation, une grande patoune pour l\'humanité.',
    subtitle: 'Grâce au Patoune projekt, mettez au point tout un programme de cours et formez vos élèves en un rien de temps !'
  },
  home: {
    yourProgrammes: 'Vos programmes de formation',
    organisationProgrammes: 'Programmes de votre organisme de formation',
    noProgrammes: 'Vous n\'avez pas encore de programme de formation.',
    startBySubscribing: 'Commencez par vous inscrire à un programme de formation en écrivant son nom dans la barre de recherche ci-dessus, ou en cliquant sur le bouton "Suivre" de la liste ci-dessous.',
    noUnsubscribedProgrammes: 'Vous suivez déjà tous les programmes de votre organisme.',
    waitForNewProgrammes: 'Pour vous inscrire à un nouveau programme, attendez que votre organisme en publie des nouveaux.'
  },
  programmes: {
    subscribe: {
      hint: 'Cliquez pour ajouter le programme entrée à la liste de vos programmes',
      table: {
        name: 'Nom',
        actions: '',
        actionLabel: 'Consulter',
        unsubscribe: 'Arrêter',
        emptySet: 'Aucun programme.'
      }
    },
    all: {
      table: {
        name: 'Nom',
        actions: '',
        subscribe: 'Suivre',
        emptySet: 'Aucun programme.'
      }
    },
    personInCharge: 'Responsable :',
    modules: {
      title: 'Modules du programme',
    }
  },
  modules: {
    exercises: {
      title: 'Exercices du module',
    },
    table: {
      name: "Nom",
      actions: "",
      actionLabel: "Consulter",
      emptySet: "Aucun module."
    }
  },
  exercises: {
    table: {
      name: 'Nom',
      progressState: 'Avancement',
      theoreticalStartDate: 'Date d\'ouverture',
      theoreticalEndDate: 'Date de fermeture',
      actions: '',
      actionLabel: 'Commencer',
      emptySet: 'Aucun exercice.'
    },
    metadata: {
      duration: "Durée prévue :",
      resource: "Lien vers la ressource liée :",
      viewResource: "Ouvrir...",
      table: {
        parentModule: "Module de l'exercice",
        theoreticalStartDate: "Date d'ouverture",
        theoreticalEndDate: "Date de fermeture",
        practicalStartDate: "Commencé le",
        practicalEndDate: "Terminé le",
        notStartedYet: "Pas encore commencé",
        notCompletedYet: "Pas encore terminé"
      },
      comments: "Commentaires de l'exercice",
      newComment: "Écrire un nouveau commentaire",
      addComment: "Envoyer le commentaire"
    },
    actions: {
      start: 'Commencer l\'exercice',
      complete: 'Terminer l\'exercice',
    },
    states: {
      all: "Tous les états",
      yetToBeDone: "A faire",
      inProgress: "En cours",
      completed: "Terminé",
    },
    opening: {
      all: "Tous les exercices",
      yetToBeOpened: "Bientôt ouverts",
      opened: "Ouverts",
      closed: "Fermés"
    }
  },
  trophies: {
    title: "Mes trophées",
    table: {
      name: "Nom",
      earningDate: "Date d'acquisition",
      type: "Type",
      actions: "",
      actionLabel: "Consulter",
      emptySet: "Commencez par terminer un défi ou un programme pour ajouter des éléments à la liste"
    }
  },
  profile: {
    actions: {
      edit: "Modifier mon profil",
      checkWebsite: "Visiter le site"
    },
    edition: {
      title: "Modification de votre profil",
      form: {
        names: "Noms",
        phoneNumber: "Numéro de téléphone",
        profilePictureUri: "Adresse de la photo de profil",
        biography: "Biographie",
        biographyHint: "Écrivez quelques mots à propos de vous.",
        actions: {
          cancel: "Annuler",
          save: "Enregistrer"
        }
      }
    }
  }
};
