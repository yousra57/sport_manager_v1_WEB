import { ScrollView, StyleSheet, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

// Données d'exemple pour l'accueil (remplacées plus tard par l'API)
const stats = [
  { id: 1, label: "Équipes", valeur: 3 },
  { id: 2, label: "Joueurs", valeur: 33 },
  { id: 3, label: "Blessés", valeur: 2 },
  { id: 4, label: "Matchs joués", valeur: 6 },
];

const dernieresEquipes = [
  { id: 1, nom: "Paris FC", nbJoueurs: 11, couleur: "#0055A4" },
  { id: 2, nom: "Lyon United", nbJoueurs: 11, couleur: "#1E3A8A" },
];

const derniersBlesses = [
  { id: 1, nom: "Raphaël Duval", poste: "Défenseur", equipe: "Paris FC" },
  { id: 2, nom: "Karim Haddad", poste: "Attaquant", equipe: "Marseille City" },
];

export default function AccueilScreen() {
  return (
    <SafeAreaView style={styles.ecran}>
      <ScrollView contentContainerStyle={styles.contenu}>
        {/* Bandeau de bienvenue */}
        <View style={styles.bandeau}>
          <Text style={styles.etiquette}>ESPACE COACH</Text>
          <Text style={styles.titre}>Bonjour, coach !</Text>
          <Text style={styles.sousTitre}>
            Voici le résumé de votre club et de vos effectifs.
          </Text>
        </View>

        {/* Grille des 4 statistiques (2 par ligne) */}
        <View style={styles.grilleStats}>
          {stats.map((stat) => (
            <View key={stat.id} style={styles.carteStat}>
              <Text style={styles.statValeur}>{stat.valeur}</Text>
              <Text style={styles.statLabel}>{stat.label}</Text>
            </View>
          ))}
        </View>

        {/* Section dernières équipes */}
        <Text style={styles.titreSection}>Mes équipes</Text>
        {dernieresEquipes.map((equipe) => (
          <View key={equipe.id} style={styles.carte}>
            <View style={[styles.pastille, { backgroundColor: equipe.couleur }]}>
              <Text style={styles.pastilleTexte}>{equipe.nom[0]}</Text>
            </View>
            <View style={styles.infos}>
              <Text style={styles.nomElement}>{equipe.nom}</Text>
              <Text style={styles.details}>{equipe.nbJoueurs} joueurs</Text>
            </View>
          </View>
        ))}

        {/* Section derniers joueurs blessés */}
        <Text style={styles.titreSection}>Derniers joueurs blessés</Text>
        {derniersBlesses.map((joueur) => (
          <View key={joueur.id} style={styles.carte}>
            <View style={styles.infos}>
              <Text style={styles.nomElement}>{joueur.nom}</Text>
              <Text style={styles.details}>
                {joueur.poste} • {joueur.equipe}
              </Text>
            </View>
            <View style={styles.badgeRouge}>
              <Text style={styles.texteRouge}>Blessé</Text>
            </View>
          </View>
        ))}
      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  ecran: {
    flex: 1,
    backgroundColor: "#f4f7f5",
  },
  contenu: {
    padding: 16,
    gap: 12,
  },
  bandeau: {
    backgroundColor: "#08794b",
    padding: 18,
    borderRadius: 16,
  },
  etiquette: {
    color: "#c7f0dc",
    fontSize: 12,
    fontWeight: "bold",
  },
  titre: {
    color: "#ffffff",
    fontSize: 24,
    fontWeight: "bold",
    marginTop: 4,
  },
  sousTitre: {
    color: "#e4f3e8",
    fontSize: 14,
    marginTop: 6,
  },
  grilleStats: {
    flexDirection: "row", // Aligne en ligne
    flexWrap: "wrap", // Passe automatiquement à la ligne suivante
    justifyContent: "space-between",
    gap: 10,
  },
  carteStat: {
    width: "48%", // 2 cartes par ligne
    backgroundColor: "#ffffff",
    padding: 14,
    borderRadius: 14,
    borderWidth: 1,
    borderColor: "#e4ebe6",
  },
  statValeur: {
    fontSize: 24,
    fontWeight: "bold",
    color: "#14251d",
  },
  statLabel: {
    fontSize: 13,
    color: "#6b7a72",
    marginTop: 2,
  },
  titreSection: {
    fontSize: 18,
    fontWeight: "bold",
    color: "#14251d",
    marginTop: 6,
  },
  carte: {
    flexDirection: "row",
    alignItems: "center",
    backgroundColor: "#ffffff",
    padding: 14,
    borderRadius: 14,
    borderWidth: 1,
    borderColor: "#e4ebe6",
    gap: 12,
  },
  pastille: {
    width: 40,
    height: 40,
    borderRadius: 20,
    alignItems: "center",
    justifyContent: "center",
  },
  pastilleTexte: {
    color: "#ffffff",
    fontSize: 16,
    fontWeight: "bold",
  },
  infos: {
    flex: 1,
  },
  nomElement: {
    fontSize: 15,
    fontWeight: "bold",
    color: "#14251d",
  },
  details: {
    fontSize: 13,
    color: "#6b7a72",
    marginTop: 2,
  },
  badgeRouge: {
    backgroundColor: "#fceaea",
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: 999,
  },
  texteRouge: {
    color: "#b42318",
    fontSize: 12,
    fontWeight: "bold",
  },
});
