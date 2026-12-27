import { Ionicons } from "@expo/vector-icons";
import { Tabs } from "expo-router";

// Barre de navigation en bas de l'application
export default function TabsLayout() {
  return (
    <Tabs
      screenOptions={{
        headerShown: false, // On cache l'en-tête automatique (chaque page a déjà son titre)
        tabBarActiveTintColor: "#08794b", // Couleur de l'onglet actif
        tabBarInactiveTintColor: "#6b7a72", // Couleur des autres onglets
        tabBarStyle: {
          backgroundColor: "#ffffff",
          borderTopColor: "#e4ebe6",
        },
      }}
    >
      {/* Onglet Accueil -> fichier accueil.tsx */}
      <Tabs.Screen
        name="accueil"
        options={{
          title: "Accueil",
          tabBarIcon: ({ color, size }) => (
            <Ionicons name="home-outline" size={size} color={String(color)} />
          ),
        }}
      />

      {/* Onglet Matchs -> fichier matchs.tsx */}
      <Tabs.Screen
        name="matchs"
        options={{
          title: "Matchs",
          tabBarIcon: ({ color, size }) => (
            <Ionicons name="football-outline" size={size} color={String(color)} />
          ),
        }}
      />

      {/* Onglet Équipes -> fichier equipes.tsx */}
      <Tabs.Screen
        name="equipes"
        options={{
          title: "Équipes",
          tabBarIcon: ({ color, size }) => (
            <Ionicons name="people-outline" size={size} color={String(color)} />
          ),
        }}
      />

      {/* Onglet Joueurs -> fichier joueurs.tsx */}
      <Tabs.Screen
        name="joueurs"
        options={{
          title: "Joueurs",
          tabBarIcon: ({ color, size }) => (
            <Ionicons name="person-outline" size={size} color={String(color)} />
          ),
        }}
      />

      {/* Onglet Profil -> fichier profil.tsx */}
      <Tabs.Screen
        name="profil"
        options={{
          title: "Profil",
          tabBarIcon: ({ color, size }) => (
            <Ionicons name="person-circle-outline" size={size} color={String(color)} />
          ),
        }}
      />
    </Tabs>
  );
}
