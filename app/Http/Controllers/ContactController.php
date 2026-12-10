<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    // READ - Display all contacts
    public function index()
    {
        $contacts = Contact::all();

        return view('contacts.index', compact('contacts'));
    }

    // CREATE - Show form
    public function create()
    {
        return view('contacts.create');
    }

    // STORE - Save contact data
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:20',
            'email' => 'required|email|unique:contacts,email',
            'address' => 'required|string'
        ]);

        Contact::create($request->only(
            'name',
            'number',
            'email',
            'address'
        ));

        return redirect()->route('contacts.index')
            ->with('success', 'Contact added successfully!');
    }

    // EDIT - Show existing data
    public function edit($id)
    {
        $contact = Contact::findOrFail($id);

        return view('contacts.edit', compact('contact'));
    }

    // UPDATE - Update contact data
    public function update(Request $request, $id)
    {
        dd($request->all());
        $contact = Contact::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:20',
            'email' => 'required|email|unique:contacts,email,' . $contact->id,
            'address' => 'required|string'
        ]);

        $contact->update($request->only(
            'name',
            'number',
            'email',
            'address'
        ));

        return redirect()->route('contacts.index')
            ->with('success', 'Contact updated successfully!');
    }

    // DELETE - Delete contact
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);

        $contact->delete();

        return redirect()->route('contacts.index')
            ->with('success', 'Contact deleted successfully!');
    }
}
