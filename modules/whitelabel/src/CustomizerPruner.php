<?php

declare(strict_types=1);

namespace WhiteLabel;

/** Removes technical panels, help lists and YOOtheme's news from the customizer config array (client view). */
final class CustomizerPruner
{
    /**
     * @param array<mixed> $customizer value of config `customizer`
     * @return array<mixed>
     */
    public static function prune(array $customizer, bool $hideTechnical, bool $hideHelp): array
    {
        if ($hideTechnical) {
            foreach (ProtectedKeys::MENU_ITEMS as $item) {
                unset($customizer['sections']['settings']['fields']['settings']['items'][$item]);
            }
            foreach (PanelFields::hiddenPanels($customizer) as $panel) {
                unset($customizer['panels'][$panel]);
            }
        }

        if ($hideHelp) {
            // Set for the first user who opens the customizer after a YOOtheme update: opens the
            // "What's New in YOOtheme Pro" modal. The agency still finds it in Settings → About.
            unset($customizer['news']);
        }

        // YOOtheme renders a help button only where a `help` list exists, so removing every list
        // also removes the buttons and the hard-coded "Support Center" link of the help modal.
        return $hideHelp ? self::stripHelp($customizer) : $customizer;
    }

    /**
     * @param array<mixed> $node
     * @return array<mixed>
     */
    private static function stripHelp(array $node): array
    {
        foreach ($node as $key => $value) {
            if ($key === 'help' && is_array($value)) {
                unset($node[$key]);
            } elseif (is_array($value)) {
                $node[$key] = self::stripHelp($value);
            }
        }

        return $node;
    }
}
