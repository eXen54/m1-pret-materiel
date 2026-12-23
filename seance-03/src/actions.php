<?php

function action_accueil()
{
    echo 'test_backend';
}

function action_liste()
{
    echo 'action_liste';
}

function action_detail($id)
{
    echo 'action_detail : ' . $id;
}

function action_formulaire()
{
    echo 'action_formulaire';
}

function action_enregistrer()
{
    echo 'action_enregistrer';
}

function action_retour($id)
{
    echo 'action_retour : ' . $id;
}