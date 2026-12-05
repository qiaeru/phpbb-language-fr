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
	'APPROVE'                           => 'Approuver',
	'ATTACHMENT'                        => 'Pièce jointe',
	'ATTACHMENT_FUNCTIONALITY_DISABLED' => 'Les pièces jointes ont été désactivées.',

	'BOOKMARK_ADDED'        => 'Le sujet a été ajouté aux favoris.',
	'BOOKMARK_ERR'          => 'Impossible d’ajouter le sujet aux favoris. Réessayez plus tard.',
	'BOOKMARK_REMOVED'      => 'Le sujet a été supprimé de vos favoris.',
	'BOOKMARK_TOPIC'        => 'Ajouter ce sujet aux favoris',
	'BOOKMARK_TOPIC_REMOVE' => 'Supprimer ce sujet de vos favoris',
	'BUMPED_BY'             => 'Dernière remontée par %1$s le %2$s.',
	'BUMP_TOPIC'            => 'Remonter le sujet',

	'DELETE_TOPIC'        => 'Supprimer le sujet',
	'DELETED_INFORMATION' => 'Supprimé par %1$s le %2$s',
	'DISAPPROVE'          => 'Refuser',
	'DOWNLOAD_NOTICE'     => 'Vous n’avez pas l’autorisation de consulter les pièces jointes insérées dans ce message.',

	'EDITED_TIMES_TOTAL' => [
		1 => 'Dernière modification par %2$s le %3$s, modifié %1$d fois.',
		2 => 'Dernière modification par %2$s le %3$s, modifié %1$d fois.',
	],
	'EMAIL_TOPIC'         => 'Envoyer le sujet par e-mail',
	'ERROR_NO_ATTACHMENT' => 'La pièce jointe est introuvable.',

	'FILE_NOT_FOUND_404' => 'Le fichier « %s » est introuvable.',
	'FORK_TOPIC'         => 'Copier le sujet',
	'FULL_EDITOR'        => 'Éditeur avancé et prévisualisation',

	'LINKAGE_FORBIDDEN'  => 'Vous n’avez pas l’autorisation de consulter, télécharger ou insérer des liens vers ce site.',
	'LOGIN_NOTIFY_TOPIC' => 'Vous avez reçu une notification concernant un message de ce sujet. Connectez-vous pour le consulter.',
	'LOGIN_VIEWTOPIC'    => 'Connectez-vous ou créez un compte pour consulter ce sujet.',

	'MAKE_ANNOUNCE'      => 'Transformer en annonce',
	'MAKE_GLOBAL'        => 'Transformer en annonce générale',
	'MAKE_NORMAL'        => 'Transformer en sujet standard',
	'MAKE_STICKY'        => 'Transformer en note',
	'MAX_OPTIONS_SELECT' => [
		1 => 'Vous pouvez sélectionner jusqu’à %d option',
		2 => 'Vous pouvez sélectionner jusqu’à %d options',
	],
	'MISSING_INLINE_ATTACHMENT' => 'La pièce jointe « %s » n’est plus disponible.',
	'MOVE_TOPIC'                => 'Déplacer le sujet',

	'NO_ATTACHMENT_SELECTED' => 'Vous n’avez sélectionné aucune pièce jointe à télécharger ou consulter.',
	'NO_NEWER_TOPICS'        => 'Aucun sujet plus récent n’a été publié dans ce forum.',
	'NO_OLDER_TOPICS'        => 'Aucun sujet plus ancien n’a été publié dans ce forum.',
	'NO_UNREAD_POSTS'        => 'Aucun message non lu dans ce sujet.',
	'NO_VOTE_OPTION'         => 'Vous devez sélectionner une option pour voter.',
	'NO_VOTES'               => 'Aucun vote',
	'NO_AUTH_PRINT_TOPIC'    => 'Vous n’avez pas l’autorisation d’imprimer les sujets.',

	'POLL_ENDED_AT'        => 'Le sondage est terminé depuis le %s',
	'POLL_RUN_TILL'        => 'Le sondage est actif jusqu’au %s',
	'POLL_VOTED_OPTION'    => 'Vous avez voté pour cette option',
	'POST_DELETED_RESTORE' => 'Le message a été supprimé. Il peut être restauré.',
	'PRINT_TOPIC'          => 'Aperçu avant impression',

	'QUICK_MOD'  => 'Actions rapides de modération',
	'QUICKREPLY' => 'Réponse rapide',

	'REPLY_TO_TOPIC' => 'Répondre au sujet',
	'RESTORE'        => 'Restaurer',
	'RESTORE_TOPIC'  => 'Restaurer le sujet',
	'RETURN_POST'    => '%sRevenir au message%s',

	'SUBMIT_VOTE' => 'Voter',

	'TOPIC_TOOLS' => 'Outils du sujet',
	'TOTAL_VOTES' => 'Nombre total de votes',

	'UNLOCK_TOPIC' => 'Déverrouiller le sujet',

	'VIEW_INFO'           => 'Informations sur le message',
	'VIEW_NEXT_TOPIC'     => 'Sujet suivant',
	'VIEW_PREVIOUS_TOPIC' => 'Sujet précédent',
	'VIEW_QUOTED_POST'    => 'Consulter le message cité',
	'VIEW_RESULTS'        => 'Consulter les résultats',
	'VIEW_TOPIC_POSTS'    => [
		1 => '%d message',
		2 => '%d messages',
	],
	'VIEW_UNREAD_POST' => 'Premier message non lu',
	'VOTE_ALREADY_CAST' => 'Vous avez déjà voté dans ce sondage.',
	'VOTE_SUBMITTED'   => 'Votre vote a bien été comptabilisé.',
	'VOTE_CONVERTED'   => 'Les votes d’un sondage converti ne peuvent pas être modifiés.',
]);
