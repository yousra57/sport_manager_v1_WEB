import { inscrireCoach } from "@/data/auth";
import { Link, useRouter } from "expo-router";
import { useRef, useState, type ComponentRef } from "react";
import {
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
  ScrollView,
  StyleSheet,
  Text,
  TextInput,
  TouchableOpacity,
  View,
} from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

function validerNom(valeur: string): string | null {
  if (valeur.trim() === "") {
    return "Le nom est requis.";
  }
  if (valeur.trim().length > 100) {
    return "Le nom est trop long.";
  }
  return null;
}

function validerIdentifiant(valeur: string): string | null {
  if (valeur.trim() === "") {
    return "L'identifiant est requis.";
  }
  if (valeur.trim().length > 50) {
    return "L'identifiant est trop long.";
  }
  return null;
}

function validerMotDePasse(valeur: string): string | null {
  if (valeur === "") {
    return "Le mot de passe est requis.";
  }
  if (valeur.length < 6) {
    return "Le mot de passe doit contenir au moins 6 caractères.";
  }
  if (valeur.length > 72) {
    return "Le mot de passe est trop long.";
  }
  return null;
}

function validerConfirmation(
  motDePasse: string,
  confirmation: string
): string | null {
  if (confirmation === "") {
    return "Veuillez confirmer le mot de passe.";
  }
  if (confirmation !== motDePasse) {
    return "Les mots de passe ne correspondent pas.";
  }
  return null;
}

export default function InscriptionScreen() {
  const router = useRouter();
  const champIdentifiantRef = useRef<ComponentRef<typeof TextInput>>(null);
  const champMotDePasseRef = useRef<ComponentRef<typeof TextInput>>(null);
  const champConfirmationRef = useRef<ComponentRef<typeof TextInput>>(null);

  const [nom, setNom] = useState("");
  const [identifiant, setIdentifiant] = useState("");
  const [motDePasse, setMotDePasse] = useState("");
  const [confirmation, setConfirmation] = useState("");
  const [submitted, setSubmitted] = useState(false);
  const [sending, setSending] = useState(false);
  const [erreurApi, setErreurApi] = useState<string | null>(null);

  const erreurNom = validerNom(nom);
  const erreurIdentifiant = validerIdentifiant(identifiant);
  const erreurMotDePasse = validerMotDePasse(motDePasse);
  const erreurConfirmation = validerConfirmation(motDePasse, confirmation);

  async function submit() {
    if (sending) {
      return;
    }

    setSubmitted(true);
    setErreurApi(null);

    if (
      erreurNom ||
      erreurIdentifiant ||
      erreurMotDePasse ||
      erreurConfirmation
    ) {
      return;
    }

    setSending(true);
    try {
      await inscrireCoach(nom, identifiant, motDePasse);
      router.replace("/(tabs)/accueil");
    } catch (e) {
      setErreurApi(
        e instanceof Error
          ? e.message
          : "L'inscription a échoué, réessayez."
      );
    } finally {
      setSending(false);
    }
  }

  return (
    <SafeAreaView style={styles.ecran}>
      <KeyboardAvoidingView
        style={styles.flex}
        behavior={Platform.OS === "ios" ? "padding" : "height"}
      >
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
            <View style={styles.groupeChamp}>
              <TextInput
                style={[
                  styles.champ,
                  submitted && erreurNom && styles.champErreur,
                ]}
                placeholder="Nom"
                placeholderTextColor="#8a9690"
                value={nom}
                onChangeText={(texte) => {
                  setNom(texte);
                  if (erreurApi) setErreurApi(null);
                }}
                autoCapitalize="words"
                autoComplete="name"
                returnKeyType="next"
                onSubmitEditing={() => champIdentifiantRef.current?.focus()}
              />
              {submitted && erreurNom && (
                <Text style={styles.messageErreurChamp}>{erreurNom}</Text>
              )}
            </View>

            <View style={styles.groupeChamp}>
              <TextInput
                ref={champIdentifiantRef}
                style={[
                  styles.champ,
                  submitted && erreurIdentifiant && styles.champErreur,
                ]}
                placeholder="Identifiant"
                placeholderTextColor="#8a9690"
                value={identifiant}
                onChangeText={(texte) => {
                  setIdentifiant(texte);
                  if (erreurApi) setErreurApi(null);
                }}
                autoCapitalize="none"
                autoCorrect={false}
                autoComplete="username"
                returnKeyType="next"
                onSubmitEditing={() => champMotDePasseRef.current?.focus()}
              />
              {submitted && erreurIdentifiant && (
                <Text style={styles.messageErreurChamp}>{erreurIdentifiant}</Text>
              )}
            </View>

            <View style={styles.groupeChamp}>
              <TextInput
                ref={champMotDePasseRef}
                style={[
                  styles.champ,
                  submitted && erreurMotDePasse && styles.champErreur,
                ]}
                placeholder="Mot de passe"
                placeholderTextColor="#8a9690"
                value={motDePasse}
                onChangeText={(texte) => {
                  setMotDePasse(texte);
                  if (erreurApi) setErreurApi(null);
                }}
                secureTextEntry
                autoComplete="new-password"
                returnKeyType="next"
                onSubmitEditing={() => champConfirmationRef.current?.focus()}
              />
              {submitted && erreurMotDePasse && (
                <Text style={styles.messageErreurChamp}>{erreurMotDePasse}</Text>
              )}
            </View>

            <View style={styles.groupeChamp}>
              <TextInput
                ref={champConfirmationRef}
                style={[
                  styles.champ,
                  submitted && erreurConfirmation && styles.champErreur,
                ]}
                placeholder="Confirmer le mot de passe"
                placeholderTextColor="#8a9690"
                value={confirmation}
                onChangeText={(texte) => {
                  setConfirmation(texte);
                  if (erreurApi) setErreurApi(null);
                }}
                secureTextEntry
                autoComplete="new-password"
                returnKeyType="done"
                onSubmitEditing={submit}
              />
              {submitted && erreurConfirmation && (
                <Text style={styles.messageErreurChamp}>
                  {erreurConfirmation}
                </Text>
              )}
            </View>

            {erreurApi && (
              <View style={styles.boiteErreur}>
                <Text style={styles.texteErreurApi}>{erreurApi}</Text>
              </View>
            )}

            <TouchableOpacity
              style={[styles.bouton, sending && styles.boutonEnvoi]}
              activeOpacity={0.8}
              disabled={sending}
              onPress={submit}
            >
              {sending ? (
                <ActivityIndicator color="#ffffff" />
              ) : (
                <Text style={styles.boutonTexte}>Créer un compte</Text>
              )}
            </TouchableOpacity>
          </View>

          {/* Lien vers la connexion */}
          <View style={styles.pied}>
            <Text style={styles.piedTexte}>Déjà un compte ? </Text>
            <Link href="/auth/connexion" style={styles.lien}>
              Se connecter
            </Link>
          </View>
        </ScrollView>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  ecran: {
    flex: 1,
    backgroundColor: "#f4f7f5",
  },
  flex: {
    flex: 1,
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
  groupeChamp: {
    gap: 4,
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
  champErreur: {
    borderColor: "#b42318",
  },
  messageErreurChamp: {
    fontSize: 13,
    color: "#b42318",
    paddingHorizontal: 4,
  },
  boiteErreur: {
    backgroundColor: "#fceaea",
    borderRadius: 12,
    padding: 12,
  },
  texteErreurApi: {
    fontSize: 14,
    color: "#b42318",
    textAlign: "center",
  },
  bouton: {
    backgroundColor: "#08794b",
    paddingVertical: 14,
    borderRadius: 12,
    alignItems: "center",
    marginTop: 6,
  },
  boutonEnvoi: {
    opacity: 0.75,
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
