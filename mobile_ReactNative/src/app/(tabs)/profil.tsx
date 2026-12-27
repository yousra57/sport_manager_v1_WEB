import { useRouter } from "expo-router";
import { ScrollView, StyleSheet, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

// Données d'exemple du coach connecté (remplacées plus tard par l'API)
const coach = {
  nom: "Coach principal",
  identifiant: "coach",
  equipes: 3,
  joueurs: 33,
  blesses: 2,
};

export default function ProfilScreen() {
  const router = useRouter();

  return (
    <SafeAreaView style={styles.ecran}>
      <ScrollView contentContainerStyle={styles.contenu}>
        {/* En-tête */}
        <View style={styles.entete}>
          <Text style={styles.titre}>Mon profil</Text>
          <Text style={styles.sousTitre}>Informations de votre compte coach</Text>
        </View>

        {/* Carte d'identité du coach */}
        <View style={styles.carte}>
          <View style={styles.avatar}>
            <Text style={styles.avatarTexte}>{coach.nom[0]}</Text>
          </View>
          <View style={styles.infos}>
            <Text style={styles.nomCoach}>{coach.nom}</Text>
            <Text style={styles.details}>@{coach.identifiant}</Text>
          </View>
          <View style={styles.badge}>
            <Text style={styles.badgeTexte}>Coach</Text>
          </View>
        </View>

        {/* Résumé du club */}
        <View style={styles.bloc}>
          <Text style={styles.titreBloc}>Résumé du club</Text>

          <View style={styles.ligneInfo}>
            <Text style={styles.details}>Équipes</Text>
            <Text style={styles.valeur}>{coach.equipes}</Text>
          </View>

          <View style={styles.ligneInfo}>
            <Text style={styles.details}>Joueurs</Text>
            <Text style={styles.valeur}>{coach.joueurs}</Text>
          </View>

          <View style={styles.ligneInfo}>
            <Text style={styles.details}>Joueurs blessés</Text>
            <Text style={styles.valeur}>{coach.blesses}</Text>
          </View>
        </View>

        {/* Bouton de déconnexion (renvoie vers la page connexion) */}
        <TouchableOpacity
          style={styles.boutonDeconnexion}
          activeOpacity={0.8}
          onPress={() => router.replace("/auth/connexion")}
        >
          <Text style={styles.boutonDeconnexionTexte}>Se déconnecter</Text>
        </TouchableOpacity>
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
  entete: {
    marginBottom: 4,
  },
  titre: {
    fontSize: 26,
    fontWeight: "bold",
    color: "#14251d",
  },
  sousTitre: {
    fontSize: 14,
    color: "#6b7a72",
    marginTop: 4,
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
  avatar: {
    width: 48,
    height: 48,
    borderRadius: 24,
    backgroundColor: "#08794b",
    alignItems: "center",
    justifyContent: "center",
  },
  avatarTexte: {
    color: "#ffffff",
    fontSize: 20,
    fontWeight: "bold",
  },
  infos: {
    flex: 1,
  },
  nomCoach: {
    fontSize: 16,
    fontWeight: "bold",
    color: "#14251d",
  },
  details: {
    fontSize: 14,
    color: "#6b7a72",
  },
  badge: {
    backgroundColor: "#e4f3e8",
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: 999,
  },
  badgeTexte: {
    color: "#08794b",
    fontSize: 12,
    fontWeight: "bold",
  },
  bloc: {
    backgroundColor: "#ffffff",
    padding: 16,
    borderRadius: 14,
    borderWidth: 1,
    borderColor: "#e4ebe6",
    gap: 12,
  },
  titreBloc: {
    fontSize: 16,
    fontWeight: "bold",
    color: "#14251d",
  },
  ligneInfo: {
    flexDirection: "row",
    justifyContent: "space-between",
    alignItems: "center",
  },
  valeur: {
    fontSize: 15,
    fontWeight: "bold",
    color: "#14251d",
  },
  boutonDeconnexion: {
    backgroundColor: "#fceaea",
    paddingVertical: 12,
    borderRadius: 12,
    alignItems: "center",
    marginTop: 6,
  },
  boutonDeconnexionTexte: {
    color: "#b42318",
    fontSize: 15,
    fontWeight: "bold",
  },
});
