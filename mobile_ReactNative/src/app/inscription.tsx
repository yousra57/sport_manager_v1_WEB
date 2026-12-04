import { Link, useRouter } from "expo-router";
import { useState } from "react";
import {
  ScrollView,
  StyleSheet,
  Text,
  TextInput,
  TouchableOpacity,
  View,
} from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

export default function InscriptionScreen() {
  const router = useRouter();

  const [nom, setNom] = useState("");
  const [identifiant, setIdentifiant] = useState("");
  const [motDePasse, setMotDePasse] = useState("");
  const [confirmation, setConfirmation] = useState("");

  return (
    <SafeAreaView style={styles.ecran}>
      <ScrollView
        contentContainerStyle={styles.contenu}
        keyboardShouldPersistTaps="handled"
      >
        {/* Titre centré */}
        <View style={styles.entete}>
          <Text style={styles.marque}>Sport Manager</Text>
          <Text style={styles.titre}>Inscription</Text>
        </View>

        {/* Champs de saisie */}
        <View style={styles.formulaire}>
          <TextInput
            style={styles.champ}
            placeholder="Nom"
            placeholderTextColor="#8a9690"
            value={nom}
            onChangeText={setNom}
          />

          <TextInput
            style={styles.champ}
            placeholder="Identifiant"
            placeholderTextColor="#8a9690"
            value={identifiant}
            onChangeText={setIdentifiant}
            autoCapitalize="none"
          />

          <TextInput
            style={styles.champ}
            placeholder="Mot de passe"
            placeholderTextColor="#8a9690"
            value={motDePasse}
            onChangeText={setMotDePasse}
            secureTextEntry
          />

          <TextInput
            style={styles.champ}
            placeholder="Confirmer le mot de passe"
            placeholderTextColor="#8a9690"
            value={confirmation}
            onChangeText={setConfirmation}
            secureTextEntry
          />

          <TouchableOpacity
            style={styles.bouton}
            activeOpacity={0.8}
            onPress={() => router.replace("/(tabs)")}
          >
            <Text style={styles.boutonTexte}>Créer un compte</Text>
          </TouchableOpacity>
        </View>

        {/* Lien vers la connexion */}
        <View style={styles.pied}>
          <Text style={styles.piedTexte}>Déjà un compte ? </Text>
          <Link href="/connexion" style={styles.lien}>
            Se connecter
          </Link>
        </View>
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
    flexGrow: 1,
    justifyContent: "center",
    padding: 24,
    gap: 24,
  },
  entete: {
    alignItems: "center",
    gap: 4,
  },
  marque: {
    fontSize: 13,
    fontWeight: "bold",
    color: "#08794b",
    textTransform: "uppercase",
    letterSpacing: 1,
  },
  titre: {
    fontSize: 28,
    fontWeight: "bold",
    color: "#14251d",
  },
  formulaire: {
    gap: 12,
  },
  champ: {
    backgroundColor: "#ffffff",
    borderWidth: 1,
    borderColor: "#dfe7e2",
    borderRadius: 12,
    paddingHorizontal: 14,
    paddingVertical: 14,
    fontSize: 15,
    color: "#14251d",
  },
  bouton: {
    backgroundColor: "#08794b",
    paddingVertical: 14,
    borderRadius: 12,
    alignItems: "center",
    marginTop: 6,
  },
  boutonTexte: {
    color: "#ffffff",
    fontSize: 15,
    fontWeight: "bold",
  },
  pied: {
    flexDirection: "row",
    justifyContent: "center",
  },
  piedTexte: {
    fontSize: 14,
    color: "#6b7a72",
  },
  lien: {
    fontSize: 14,
    fontWeight: "bold",
    color: "#08794b",
  },
});
