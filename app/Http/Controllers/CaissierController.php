<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Account;

class CaissierController extends Controller
{
    /**
     * Page d'accueil du caissier
     */
    public function home()
    {
        return view('caissier.home');
    }

    /**
     * Liste des comptes
     */
    public function accounts()
    {
        return view('caissier.accounts');
    }

    /**
     * Formulaire d'ajout d'un nouveau compte
     */
    public function addNewAccount()
    {
        return view('caissier.addnewaccounts');
    }

    /**
     * Page de feedback
     */
    public function feedback()
    {
        return view('caissier.feedback');
    }

    public function destroy($id)
{
    $category = User::where('id', $id)->firstOrFail();
    $category->delete();

    return redirect()->back()->with('state', 'Suppression réussie.');

}

public function save_account(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'cnic' => 'required|string|max:20',
        'accountNo' => 'required|string|unique:accounts,account_no',
        'accountType' => 'required|string|in:current,saving',
        'city' => 'required|string|max:100',
        'address' => 'required|string|max:255',
        'email' => 'required|email|unique:accounts,email',
        'password' => 'required|string|min:6',
        'balance' => 'required|numeric|min:500',
        'source' => 'required|string|max:255',
        'number' => 'required|string|max:20',
        //'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    //$imagePath = $request->file('image')->store('public/accounts');

    $account = Account::create([
        'name' => $request->name,
        'cnic' => $request->cnic,
        'account_no' => $request->accountNo,
        'account_type' => $request->accountType,
        'city' => $request->city,
        'address' => $request->address,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'balance' => $request->balance,
        'source' => $request->source,
        'contact' => $request->number,
        //'photo' => $imagePath,
    ]);

    return redirect()->back()->with('status', 'Le compte a été créé avec succès !');
}

public function update_account(Request $request, $id)
{
    $account = Account::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'cnic' => 'required|string|max:20',
        'accountNo' => 'required|string|unique:accounts,account_no,' . $id,
        'accountType' => 'required|string|in:current,saving',
        'city' => 'required|string|max:100',
        'address' => 'required|string|max:255',
        'email' => 'required|email|unique:accounts,email,' . $id,
        'password' => 'nullable|string|min:6',
        'balance' => 'required|numeric|min:0',
        'source' => 'required|string|max:255',
        'number' => 'required|string|max:20',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    if ($request->hasFile('image')) {

        $imagePath = $request->file('image')->store('public/accounts');
        $account->photo = $imagePath;
    }

    $account->name = $request->name;
    $account->cnic = $request->cnic;
    $account->account_no = $request->accountNo;
    $account->account_type = $request->accountType;
    $account->city = $request->city;
    $account->address = $request->address;
    $account->email = $request->email;
    if ($request->password) {
        $account->password = bcrypt($request->password);
    }
    $account->balance = $request->balance;
    $account->source = $request->source;
    $account->contact = $request->number;

    $account->save();

    return redirect()->back()->with('status', 'Le compte a été mis à jour avec succès !');
}



}
