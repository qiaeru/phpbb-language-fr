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
	'ACP_MODULE_MANAGEMENT_EXPLAIN' => 'Depuis cette page, vous pouvez gérer les modules. Le panneau de contrôle d’administration utilise une structure à trois niveaux (Catégorie → Catégorie → Module) tandis que les autres panneaux n’en ont que deux (Catégorie → Module). Cette structure doit être conservée. Attention : vous risquez de perdre l’accès à l’administration si vous désactivez ou supprimez les modules qui gèrent les modules eux-mêmes.',
	'ADD_MODULE'                    => 'Ajouter un module',
	'ADD_MODULE_CONFIRM'            => 'Voulez-vous vraiment ajouter ce module avec le mode sélectionné ?',
	'ADD_MODULE_TITLE'              => 'Ajouter un module',

	'CANNOT_REMOVE_MODULE'  => 'Impossible de supprimer le module : il contient des sous-modules. Supprimez ou déplacez tous les sous-modules avant de poursuivre.',
	'CATEGORY'              => 'Catégorie',
	'CHOOSE_MODE'           => 'Sélectionner un mode de module',
	'CHOOSE_MODE_EXPLAIN'   => 'Sélectionnez le mode utilisé par les modules.',
	'CHOOSE_MODULE'         => 'Sélectionner un module',
	'CHOOSE_MODULE_EXPLAIN' => 'Sélectionnez le fichier utilisé par ce module.',
	'CREATE_MODULE'         => 'Créer un nouveau module',

	'DEACTIVATED_MODULE'    => 'Module désactivé',
	'DELETE_MODULE'         => 'Supprimer le module',
	'DELETE_MODULE_CONFIRM' => 'Voulez-vous vraiment supprimer ce module ?',

	'EDIT_MODULE'         => 'Modifier le module',
	'EDIT_MODULE_EXPLAIN' => 'Depuis cette page, vous pouvez configurer les paramètres relatifs au module.',

	'HIDDEN_MODULE' => 'Module masqué',

	'MODULE'                   => 'Module',
	'MODULE_ADDED'             => 'Le module a été ajouté.',
	'MODULE_DELETED'           => 'Le module a été supprimé.',
	'MODULE_DISPLAYED'         => 'Module affiché',
	'MODULE_DISPLAYED_EXPLAIN' => 'Pour utiliser ce module sans l’afficher, désactivez cette option.',
	'MODULE_EDITED'            => 'Le module a été modifié.',
	'MODULE_ENABLED'           => 'Module activé',
	'MODULE_LANGNAME'          => 'Nom de langue du module',
	'MODULE_LANGNAME_EXPLAIN'  => 'Nom affiché du module. Saisissez une variable de langue si le nom souhaité est défini dans un fichier de langue.',
	'MODULE_TYPE'              => 'Type de module',

	'NO_CATEGORY_TO_MODULE' => 'Impossible de convertir cette catégorie en module. Supprimez ou déplacez tous les sous-modules avant de poursuivre.',
	'NO_MODULE'             => 'Aucun module n’a été trouvé.',
	'NO_MODULE_ID'          => 'L’identifiant du module n’a pas été indiqué.',
	'NO_MODULE_LANGNAME'    => 'Le nom de langue du module n’a pas été indiqué.',
	'NO_PARENT'             => 'Aucun parent',

	'PARENT'          => 'Parent',
	'PARENT_NO_EXIST' => 'Le parent est introuvable.',

	'SELECT_MODULE' => 'Sélectionner un module',
]);
