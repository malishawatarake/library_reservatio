% Keep the RULES (The reasoning logic)
% These stay the same because they define HOW to think, not WHAT the data is.

suggest_seat(ID, Feature) :- seat_data(ID, Feature).
suggest_seat(ID, Zone) :- seat_data(ID, Zone).

% Complex Rule: Ideal for long study
best_for_exams(ID) :- seat_data(ID, charger), seat_data(ID, quiet).