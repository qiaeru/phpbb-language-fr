<?php
/**
 * This file is part of the French language pack for the
 * phpBB forum software.
 *
 * @copyright (c) phpBB Limited <https://www.phpbb.com>
 * @copyright (c) Qiaeru <https://qiaeru.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * For more information about the language pack, please visit
 * https://www.phpbb.com/customise/db/translation/french/
 */

/**
 * DO NOT CHANGE
 */
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine

$lang = array_merge($lang, [
	'ACP_SEARCH_INDEX_EXPLAIN'    => 'Depuis cette page, vous pouvez gérer les index des méthodes d’indexation de la recherche. Le moteur de recherche n’utilise qu’une seule méthode à la fois ; supprimez les index inutilisés. Après la modification de certains paramètres de recherche (notamment le nombre minimal et maximal de caractères), il peut être utile de recréer l’index pour qu’il les prenne en compte.',
	'ACP_SEARCH_SETTINGS_EXPLAIN' => 'Depuis cette page, vous pouvez définir la méthode d’indexation utilisée lors de l’indexation des messages et de l’exécution des recherches. Plusieurs options influent sur la fréquence de ces opérations. Certains paramètres sont communs à toutes les méthodes d’indexation.',

	'COMMON_WORD_THRESHOLD'           => 'Seuil de mot commun',
	'COMMON_WORD_THRESHOLD_EXPLAIN'   => 'Les mots contenus dans un pourcentage de messages supérieur à cette valeur seront considérés comme communs. Les mots communs sont ignorés des recherches. Réglez cette valeur sur « 0 » pour désactiver ce comportement. Ce seuil ne s’applique que si le forum compte plus de 100 messages. Pour que les mots communs soient reconsidérés, vous devez recréer l’index.',
	'CONFIRM_SEARCH_BACKEND'          => 'Voulez-vous vraiment changer de méthode d’indexation ? Après la modification, vous devez créer un index. Si vous ne prévoyez pas de revenir à l’ancienne méthode d’indexation, vous pouvez aussi la supprimer pour libérer des ressources système.',
	'CONTINUE_DELETING_INDEX'         => 'Continuer la suppression de l’ancien index',
	'CONTINUE_DELETING_INDEX_EXPLAIN' => 'Une suppression de l’ancien index est en cours. Terminez-la ou annulez-la pour accéder à la page de l’index de recherche.',
	'CONTINUE_INDEXING'               => 'Continuer l’indexation en cours',
	'CONTINUE_INDEXING_EXPLAIN'       => 'Une indexation est en cours. Terminez-la ou annulez-la pour accéder à la page de l’index de recherche.',
	'CREATE_INDEX'                    => 'Créer un index',

	'DEFAULT_SEARCH_RETURN_CHARS'         => 'Nombre de caractères retournés par défaut',
	'DEFAULT_SEARCH_RETURN_CHARS_EXPLAIN' => 'Le nombre de caractères par défaut qui sera renvoyé lors de la recherche. Une valeur définie sur « 0 » renverra l’ensemble du message.',
	'DELETE_INDEX'                        => 'Supprimer un index',
	'DELETING_INDEX_IN_PROGRESS'          => 'La suppression de l’index est en cours…',
	'DELETING_INDEX_IN_PROGRESS_EXPLAIN'  => 'La méthode d’indexation est en train de vider son index. Cela peut prendre quelques minutes.',

	'FULLTEXT_MYSQL_INCOMPATIBLE_DATABASE'    => 'L’indexation plein texte MySQL nécessite MySQL 4 ou une version plus récente.',
	'FULLTEXT_MYSQL_NOT_SUPPORTED'            => 'L’indexation plein texte MySQL nécessite des tables MyISAM ou InnoDB. Les tables InnoDB exigent MySQL 5.6.8 ou plus récent.',
	'FULLTEXT_MYSQL_TOTAL_POSTS'              => 'Nombre total de messages indexés',
	'FULLTEXT_MYSQL_MIN_SEARCH_CHARS_EXPLAIN' => 'Les mots contenant au moins ce nombre de caractères seront indexés. Seuls vous et votre hébergeur web pouvez modifier cette option via la configuration MySQL.',
	'FULLTEXT_MYSQL_MAX_SEARCH_CHARS_EXPLAIN' => 'Les mots ne dépassant pas ce nombre de caractères seront indexés. Seuls vous et votre hébergeur web pouvez modifier cette option via la configuration MySQL.',

	'FULLTEXT_POSTGRES_INCOMPATIBLE_DATABASE' => 'L’indexation plein texte PostgreSQL ne peut être utilisée qu’avec PostgreSQL.',
	'FULLTEXT_POSTGRES_TOTAL_POSTS'           => 'Nombre total de messages indexés',
	'FULLTEXT_POSTGRES_VERSION_CHECK'         => 'Version de PostgreSQL :',
	'FULLTEXT_POSTGRES_TS_NAME'               => 'Profil de configuration de la recherche de texte :',
	'FULLTEXT_POSTGRES_MIN_WORD_LEN'          => 'Longueur minimale des mots-clés',
	'FULLTEXT_POSTGRES_MAX_WORD_LEN'          => 'Longueur maximale des mots-clés',
	'FULLTEXT_POSTGRES_VERSION_CHECK_EXPLAIN' => 'Cette méthode d’indexation nécessite PostgreSQL 8.3 ou une version plus récente.',
	'FULLTEXT_POSTGRES_TS_NAME_EXPLAIN'       => 'Le profil de configuration de la recherche de texte détermine l’analyseur syntaxique et le dictionnaire.',
	'FULLTEXT_POSTGRES_MIN_WORD_LEN_EXPLAIN'  => 'Les mots contenant au moins ce nombre de caractères seront pris en compte dans la requête envoyée à la base de données.',
	'FULLTEXT_POSTGRES_MAX_WORD_LEN_EXPLAIN'  => 'Les mots ne dépassant pas ce nombre de caractères seront pris en compte dans la requête envoyée à la base de données.',

	'FULLTEXT_SPHINX_CONFIGURE'                 => 'Configurez les paramètres suivants pour générer le fichier de configuration de Sphinx.',
	'FULLTEXT_SPHINX_DATA_PATH'                 => 'Chemin vers le répertoire de données',
	'FULLTEXT_SPHINX_DATA_PATH_EXPLAIN'         => 'Ce répertoire stockera les index et les fichiers d’historique. Créez-le en dehors des répertoires accessibles depuis le web et terminez le chemin par une barre oblique.',
	'FULLTEXT_SPHINX_DELTA_POSTS'               => 'Nombre de messages dans l’index « delta » fréquemment mis à jour',
	'FULLTEXT_SPHINX_HOST'                      => 'Hôte du démon de recherche Sphinx',
	'FULLTEXT_SPHINX_HOST_EXPLAIN'              => 'Hôte sur lequel le démon de recherche Sphinx (« searchd ») écoute. Si vous laissez ce champ vide, l’hôte par défaut (« localhost ») sera utilisé.',
	'FULLTEXT_SPHINX_INDEXER_MEM_LIMIT'         => 'Limite de mémoire de l’indexeur',
	'FULLTEXT_SPHINX_INDEXER_MEM_LIMIT_EXPLAIN' => 'Cette valeur doit être inférieure à la quantité de mémoire vive disponible sur votre serveur. Si vous rencontrez régulièrement des problèmes de performance, l’indexeur consomme probablement trop de ressources : réduisez la mémoire qui lui est allouée.',
	'FULLTEXT_SPHINX_MAIN_POSTS'                => 'Nombre de messages dans l’index principal',
	'FULLTEXT_SPHINX_PORT'                      => 'Port du démon de recherche Sphinx',
	'FULLTEXT_SPHINX_PORT_EXPLAIN'              => 'Port sur lequel le démon de recherche Sphinx (« searchd ») écoute. Si vous laissez ce champ vide, le port par défaut de l’API de Sphinx (9312) sera utilisé.',
	'FULLTEXT_SPHINX_WRONG_DATABASE'            => 'La recherche Sphinx pour phpBB ne fonctionne qu’avec MySQL et PostgreSQL.',
	'FULLTEXT_SPHINX_CONFIG_FILE'               => 'Fichier de configuration de Sphinx',
	'FULLTEXT_SPHINX_CONFIG_FILE_EXPLAIN'       => 'Le contenu du fichier de configuration de Sphinx. Ce contenu doit être retranscrit dans le fichier « sphinx.conf » utilisé par le démon de recherche Sphinx. Remplacez les marques substitutives « [dbuser] » et « [dbpassword] » par vos identifiants de base de données.',
	'FULLTEXT_SPHINX_NO_CONFIG_DATA'            => 'Le chemin vers le répertoire de données Sphinx n’a pas été renseigné. Indiquez-le et validez le formulaire pour générer le fichier de configuration.',

	'GENERAL_SEARCH_SETTINGS' => 'Paramètres généraux de la recherche',
	'GO_TO_SEARCH_INDEX'      => 'Aller sur la page d’index de la recherche',

	'INDEX_STATS'                  => 'Statistiques de l’index',
	'INDEXING_IN_PROGRESS'         => 'Indexation en cours…',
	'INDEXING_IN_PROGRESS_EXPLAIN' => 'La méthode d’indexation de la recherche est actuellement en train d’indexer tous les messages du forum. Ce processus peut durer de quelques minutes à quelques heures selon la taille de votre forum.',

	'LIMIT_SEARCH_LOAD'         => 'Limite de la charge du système de la page de recherche',
	'LIMIT_SEARCH_LOAD_EXPLAIN' => 'Si la charge du système dépasse cette valeur durant une minute, la page de recherche sera automatiquement désactivée. Une valeur de « 1.0 » correspond à 100 % de l’utilisation d’un processeur. Cette fonctionnalité ne fonctionne que sur les serveurs basés sur UNIX.',

	'MAX_SEARCH_CHARS'                => 'Nombre maximal de caractères indexés dans la recherche',
	'MAX_SEARCH_CHARS_EXPLAIN'        => 'Les mots ne dépassant pas ce nombre de caractères seront indexés.',
	'MAX_NUM_SEARCH_KEYWORDS'         => 'Nombre maximal de mots clés',
	'MAX_NUM_SEARCH_KEYWORDS_EXPLAIN' => 'Le nombre maximal de mots-clés que les utilisateurs pourront rechercher. Réglez cette valeur sur « 0 » si vous ne souhaitez pas limiter le nombre de mots-clés.',
	'MIN_SEARCH_CHARS'                => 'Nombre minimal de caractères indexés dans la recherche',
	'MIN_SEARCH_CHARS_EXPLAIN'        => 'Les mots contenant au moins ce nombre de caractères seront indexés.',
	'MIN_SEARCH_AUTHOR_CHARS'         => 'Nombre minimal de caractères des noms d’auteur',
	'MIN_SEARCH_AUTHOR_CHARS_EXPLAIN' => 'Le nombre minimal de caractères que les utilisateurs devront saisir lorsqu’ils effectuent une recherche d’auteurs en utilisant un astérisque « * » comme métacaractère passe-partout. Si les noms d’auteur sont plus courts que la valeur saisie dans ce champ, les utilisateurs devront saisir les noms d’utilisateur complets.',

	'PROGRESS_BAR' => 'Barre de progression',

	'SEARCH_GUEST_INTERVAL'             => 'Intervalle entre deux recherches des invités',
	'SEARCH_GUEST_INTERVAL_EXPLAIN'     => 'Délai (en secondes) avant qu’un invité puisse effectuer une nouvelle recherche. Si un invité est en train de chercher, les autres invités doivent patienter ce délai avant de pouvoir lancer leur propre recherche.',
	'SEARCH_INDEX_CREATE_REDIRECT'      => [
		1 => 'Tous les messages allant jusqu’au message dont l’identifiant est %2$d sont désormais indexés, dont %1$d message pour cette étape.',
		2 => 'Tous les messages allant jusqu’au message dont l’identifiant est %2$d sont désormais indexés, dont %1$d messages pour cette étape.',
	],
	'SEARCH_INDEX_CREATE_REDIRECT_RATE' => [
		1 => 'Le taux d’indexation actuel est d’approximativement %1$.1f message par seconde.',
		2 => 'Le taux d’indexation actuel est d’approximativement %1$.1f messages par seconde.',
	],
	'SEARCH_INDEX_DELETE_REDIRECT'      => [
		1 => 'Tous les messages allant jusqu’au message dont l’identifiant est %2$d sont désormais supprimés de l’index de recherche, dont %1$d message pour cette étape.',
		2 => 'Tous les messages allant jusqu’au message dont l’identifiant est %2$d sont désormais supprimés de l’index de recherche, dont %1$d messages pour cette étape.',
	],
	'SEARCH_INDEX_DELETE_REDIRECT_RATE' => [
		1 => 'Le taux de suppression actuel est d’approximativement %1$.1f message par seconde.',
		2 => 'Le taux de suppression actuel est d’approximativement %1$.1f messages par seconde.',
	],
	'SEARCH_INDEX_CREATED'              => 'Tous les messages ont été indexés dans la base de données du forum.',
	'SEARCH_INDEX_PROGRESS'             => 'Effectué : %1$d | En attente : %2$d | Total : %3$d',
	'SEARCH_INDEX_REMOVED'              => 'L’index de recherche a été supprimé de cette méthode d’indexation.',
	'SEARCH_INTERVAL'                   => 'Intervalle entre deux recherches des utilisateurs',
	'SEARCH_INTERVAL_EXPLAIN'           => 'Délai (en secondes) avant qu’un utilisateur puisse effectuer une nouvelle recherche. L’intervalle est vérifié individuellement pour chaque utilisateur.',
	'SEARCH_STORE_RESULTS'              => 'Durée de mise en cache des résultats de recherche',
	'SEARCH_STORE_RESULTS_EXPLAIN'      => 'Le nombre de secondes qui s’écouleront avant que les résultats de recherche mis en cache soient supprimés. Réglez cette valeur sur « 0 » pour ne pas mettre en cache les résultats de recherche.',
	'SEARCH_TYPE'                       => 'Méthode d’indexation de la recherche',
	'SEARCH_TYPE_EXPLAIN'               => 'Le logiciel phpBB vous permet de choisir la méthode d’indexation qui sera utilisée lors des recherches de texte effectuées dans le contenu des messages. Par défaut, la recherche utilisera la méthode « phpBB Native Fulltext ».',
	'SWITCHED_SEARCH_BACKEND'           => 'La méthode d’indexation a été modifiée. Assurez-vous qu’un index existe pour la méthode choisie.',

	'TOTAL_WORDS'   => 'Nombre total de mots indexés',
	'TOTAL_MATCHES' => 'Nombre total de relations entre mots et messages indexées',

	'YES_SEARCH'                => 'Activer la recherche',
	'YES_SEARCH_EXPLAIN'        => 'Les utilisateurs peuvent effectuer des recherches sur votre forum, y compris des recherches de membres.',
	'YES_SEARCH_UPDATE'         => 'Activer la mise à jour plein texte',
	'YES_SEARCH_UPDATE_EXPLAIN' => 'Les index plein texte sont mis à jour à chaque publication. Cette option est ignorée si la recherche n’est pas activée.',
]);
