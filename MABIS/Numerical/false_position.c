#include <stdio.h>
#include <conio.h>
#include <math.h>
#include <stdlib.h>

#define f(x) (pow(x,2)-x-2)
#define E 0.001

int main() {
    float f1, f2, x1, x2, f0, x0;

lbl1:
    printf("Enter initial guess values: ");
    scanf("%f %f", &x1, &x2);

    f1 = f(x1);
    f2 = f(x2);

    if (f1 * f2 >= 0) {
        printf("Incorrect guess values! Choose new values.\n");
        goto lbl1;
    }
    else {
lbl2:
        x0 = x2 - (f2 * (x2 - x1)) / (f2 - f1);
        f0 = f(x0);

        if (f0 == 0) {
            printf("The required root is %f", x0);
            exit(0);
        }
        else if ((f0 * f1) < 0) {
            x2 = x0;
            f2 = f0; // Added for correct algorithm functionality
        }
        else {
            x1 = x0;
            f1 = f0; // Added for correct algorithm functionality
        }

        if (fabs(x2 - x1) / 2 <= E) {
            printf("The required root is: %f", x0);
        }
        else {
            goto lbl2;
        }
    }
    return 0;
}

